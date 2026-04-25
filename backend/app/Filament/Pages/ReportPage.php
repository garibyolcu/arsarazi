<?php

namespace App\Filament\Pages;

use App\Models\Investor;
use App\Models\OfficeExpense;
use App\Models\ServiceFee;
use App\Models\Transaction;
use App\Models\TransactionExpense;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.report-page';

    public static function getNavigationGroup(): string|\UnitEnum|null { return 'Raporlar'; }
    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-chart-bar'; }
    public static function getNavigationLabel(): string { return 'Rapor Merkezi'; }
    public function getTitle(): string { return 'Rapor Merkezi'; }

    public ?string $date_from = null;
    public ?string $date_to = null;
    public ?int $investor_id = null;

    public function mount(): void
    {
        $this->date_from = now()->startOfYear()->toDateString();
        $this->date_to = now()->toDateString();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('date_from')
                ->label('Başlangıç')
                ->default(now()->startOfYear())
                ->live(),
            DatePicker::make('date_to')
                ->label('Bitiş')
                ->default(now())
                ->live(),
            Select::make('investor_id')
                ->label('Yatırımcı (Kar/Zarar için)')
                ->options(fn () => Investor::orderBy('first_name')->get()->pluck('full_name', 'id'))
                ->searchable()
                ->placeholder('Tüm Yatırımcılar')
                ->live(),
        ])->columns(3);
    }

    public function getTransactionStats(): array
    {
        $from = $this->date_from ?? now()->startOfYear()->toDateString();
        $to = $this->date_to ?? now()->toDateString();

        $transactions = Transaction::whereBetween('transaction_date', [$from, $to])->get();

        $alimlar = $transactions->where('transaction_type', 'alim');
        $satimlar = $transactions->where('transaction_type', 'satim');

        $totalExpenses = TransactionExpense::whereHas('transaction', function ($q) use ($from, $to) {
            $q->whereBetween('transaction_date', [$from, $to]);
        })->sum('amount_try');

        $totalServiceFees = ServiceFee::whereBetween('paid_at', [$from, $to])->sum('amount_try');

        return [
            'total_count' => $transactions->count(),
            'alim_count' => $alimlar->count(),
            'satim_count' => $satimlar->count(),
            'alim_total_try' => $alimlar->sum('actual_price_try'),
            'satim_total_try' => $satimlar->sum('actual_price_try'),
            'total_expenses' => $totalExpenses,
            'total_service_fees' => $totalServiceFees,
            'net_income' => $satimlar->sum('actual_price_try') - $alimlar->sum('actual_price_try') - $totalExpenses,
        ];
    }

    public function getConsultantStats(): array
    {
        $from = $this->date_from ?? now()->startOfYear()->toDateString();
        $to = $this->date_to ?? now()->toDateString();

        return Transaction::whereBetween('transaction_date', [$from, $to])
            ->with('handledBy')
            ->get()
            ->groupBy('handled_by')
            ->map(function ($group, $userId) {
                $user = $group->first()->handledBy;
                $fees = ServiceFee::where('received_by', $userId)
                    ->whereBetween('paid_at', [$this->date_from, $this->date_to])
                    ->sum('amount_try');

                return [
                    'name' => $user?->name ?? 'Atanmamış',
                    'count' => $group->count(),
                    'total_try' => $group->sum('actual_price_try'),
                    'service_fees' => $fees,
                ];
            })
            ->sortByDesc('total_try')
            ->values()
            ->toArray();
    }

    public function getOfficeFinancials(): array
    {
        $from = $this->date_from ?? now()->startOfYear()->toDateString();
        $to = $this->date_to ?? now()->toDateString();

        $expenses = OfficeExpense::whereBetween('expense_date', [$from, $to])->get();

        $byType = $expenses->groupBy('expense_type')->map(fn ($g) => $g->sum('amount_try'));

        $income = ServiceFee::whereBetween('paid_at', [$from, $to])->sum('amount_try');

        return [
            'total_expenses' => $expenses->sum('amount_try'),
            'income' => $income,
            'net' => $income - $expenses->sum('amount_try'),
            'by_type' => $byType->toArray(),
        ];
    }

    public function getInvestorPnl(): ?array
    {
        if (!$this->investor_id) return null;

        $from = $this->date_from ?? now()->startOfYear()->toDateString();
        $to = $this->date_to ?? now()->toDateString();

        $investor = Investor::find($this->investor_id);
        if (!$investor) return null;

        $buyTransactions = Transaction::where('buyer_investor_id', $this->investor_id)
            ->whereBetween('transaction_date', [$from, $to])
            ->with('expenses')
            ->get();

        $sellTransactions = Transaction::where('seller_investor_id', $this->investor_id)
            ->whereBetween('transaction_date', [$from, $to])
            ->with('expenses')
            ->get();

        $totalBought = $buyTransactions->sum('actual_price_try');
        $totalSold = $sellTransactions->sum('actual_price_try');

        $buyExpenses = $buyTransactions->sum(fn ($t) => $t->expenses->sum('amount_try'));
        $sellExpenses = $sellTransactions->sum(fn ($t) => $t->expenses->sum('amount_try'));
        $totalExpenses = $buyExpenses + $sellExpenses;

        $grossProfit = $totalSold - $totalBought;
        $netProfit = $grossProfit - $totalExpenses;

        // Türkiye değer artış kazancı vergisi (5 yıl içinde satışta %25 stopaj tahmin)
        $estimatedTax = $netProfit > 0 ? $netProfit * 0.25 : 0;

        return [
            'investor' => $investor->full_name,
            'buy_count' => $buyTransactions->count(),
            'sell_count' => $sellTransactions->count(),
            'total_bought_try' => $totalBought,
            'total_sold_try' => $totalSold,
            'total_expenses_try' => $totalExpenses,
            'gross_profit_try' => $grossProfit,
            'net_profit_try' => $netProfit,
            'estimated_tax_try' => $estimatedTax,
            'after_tax_try' => $netProfit - $estimatedTax,
        ];
    }
}
