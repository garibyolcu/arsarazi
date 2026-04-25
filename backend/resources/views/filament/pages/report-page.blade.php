<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filtre Formu --}}
        <x-filament::section>
            <x-slot name="heading">Filtreler</x-slot>
            {{ $this->form }}
        </x-filament::section>

        @php
            $stats = $this->getTransactionStats();
            $consultants = $this->getConsultantStats();
            $financials = $this->getOfficeFinancials();
            $pnl = $this->getInvestorPnl();
        @endphp

        {{-- İşlem Özeti --}}
        <x-filament::section>
            <x-slot name="heading">İşlem Özeti</x-slot>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_count'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Toplam İşlem</p>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-green-700 dark:text-green-400">{{ $stats['alim_count'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Alım</p>
                </div>
                <div class="bg-red-50 dark:bg-red-900/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-red-700 dark:text-red-400">{{ $stats['satim_count'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Satım</p>
                </div>
                <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-4 text-center">
                    <p class="text-lg font-bold text-emerald-700 dark:text-emerald-400">
                        {{ number_format($stats['total_service_fees'], 0, ',', '.') }} ₺
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Hizmet Bedeli</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                    <p class="text-xs text-gray-400 uppercase font-semibold mb-2">Alım Toplamı</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['alim_total_try'], 0, ',', '.') }} ₺
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                    <p class="text-xs text-gray-400 uppercase font-semibold mb-2">Satım Toplamı</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['satim_total_try'], 0, ',', '.') }} ₺
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                    <p class="text-xs text-gray-400 uppercase font-semibold mb-2">İşlem Masrafları</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['total_expenses'], 0, ',', '.') }} ₺
                    </p>
                </div>
            </div>
        </x-filament::section>

        {{-- Danışman Performansı --}}
        @if(count($consultants) > 0)
        <x-filament::section>
            <x-slot name="heading">Danışman Performansı</x-slot>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">Danışman</th>
                            <th class="text-right py-2 px-3 text-gray-500 font-medium">İşlem Sayısı</th>
                            <th class="text-right py-2 px-3 text-gray-500 font-medium">Toplam Hacim</th>
                            <th class="text-right py-2 px-3 text-gray-500 font-medium">Hizmet Bedeli</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultants as $consultant)
                        <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="py-2 px-3 font-medium text-gray-900 dark:text-white">{{ $consultant['name'] }}</td>
                            <td class="py-2 px-3 text-right text-gray-600 dark:text-gray-400">{{ $consultant['count'] }}</td>
                            <td class="py-2 px-3 text-right text-gray-600 dark:text-gray-400">
                                {{ number_format($consultant['total_try'], 0, ',', '.') }} ₺
                            </td>
                            <td class="py-2 px-3 text-right font-semibold text-emerald-600 dark:text-emerald-400">
                                {{ number_format($consultant['service_fees'], 0, ',', '.') }} ₺
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>
        @endif

        {{-- Ofis Finansalları --}}
        <x-filament::section>
            <x-slot name="heading">Ofis Gelir / Gider</x-slot>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-green-700 dark:text-green-400">
                        {{ number_format($financials['income'], 0, ',', '.') }} ₺
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Hizmet Bedeli Geliri</p>
                </div>
                <div class="bg-red-50 dark:bg-red-900/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-red-700 dark:text-red-400">
                        {{ number_format($financials['total_expenses'], 0, ',', '.') }} ₺
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Ofis Giderleri</p>
                </div>
                <div class="rounded-xl p-4 text-center {{ $financials['net'] >= 0 ? 'bg-emerald-50 dark:bg-emerald-900/20' : 'bg-orange-50 dark:bg-orange-900/20' }}">
                    <p class="text-2xl font-bold {{ $financials['net'] >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-orange-700 dark:text-orange-400' }}">
                        {{ number_format($financials['net'], 0, ',', '.') }} ₺
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Net Kar / Zarar</p>
                </div>
            </div>

            @if(count($financials['by_type']) > 0)
            <div class="overflow-x-auto">
                <p class="text-xs text-gray-400 uppercase font-semibold mb-2">Gider Dağılımı</p>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="text-left py-2 px-3 text-gray-500 font-medium">Kategori</th>
                            <th class="text-right py-2 px-3 text-gray-500 font-medium">Tutar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($financials['by_type'] as $type => $amount)
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-2 px-3 capitalize text-gray-700 dark:text-gray-300">
                                {{ match($type) {
                                    'kira' => 'Kira',
                                    'fatura' => 'Fatura / Elektrik-Su-İnternet',
                                    'maas' => 'Maaş',
                                    'ekipman' => 'Ekipman',
                                    'diger' => 'Diğer',
                                    default => $type
                                } }}
                            </td>
                            <td class="py-2 px-3 text-right text-gray-900 dark:text-white font-medium">
                                {{ number_format($amount, 0, ',', '.') }} ₺
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </x-filament::section>

        {{-- Yatırımcı Kar/Zarar --}}
        @if($pnl)
        <x-filament::section>
            <x-slot name="heading">Yatırımcı Kar / Zarar — {{ $pnl['investor'] }}</x-slot>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $pnl['buy_count'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Alım İşlemi</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 text-center">
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $pnl['sell_count'] }}</p>
                    <p class="text-sm text-gray-500 mt-1">Satım İşlemi</p>
                </div>
                <div class="bg-red-50 dark:bg-red-900/20 rounded-xl p-4 text-center">
                    <p class="text-xl font-bold text-red-700 dark:text-red-400">
                        {{ number_format($pnl['total_bought_try'], 0, ',', '.') }} ₺
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Toplam Alım</p>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4 text-center">
                    <p class="text-xl font-bold text-green-700 dark:text-green-400">
                        {{ number_format($pnl['total_sold_try'], 0, ',', '.') }} ₺
                    </p>
                    <p class="text-sm text-gray-500 mt-1">Toplam Satım</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <tbody>
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-2 px-3 text-gray-500">Brüt Kar / Zarar</td>
                            <td class="py-2 px-3 text-right font-semibold {{ $pnl['gross_profit_try'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($pnl['gross_profit_try'], 0, ',', '.') }} ₺
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-2 px-3 text-gray-500">Toplam Masraf</td>
                            <td class="py-2 px-3 text-right text-red-600">
                                - {{ number_format($pnl['total_expenses_try'], 0, ',', '.') }} ₺
                            </td>
                        </tr>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <td class="py-2 px-3 font-medium text-gray-800 dark:text-gray-200">Net Kar / Zarar</td>
                            <td class="py-2 px-3 text-right font-bold text-lg {{ $pnl['net_profit_try'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($pnl['net_profit_try'], 0, ',', '.') }} ₺
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="py-2 px-3 text-gray-500 text-xs">Tahmini Vergi (%25 Stopaj — 5 yıl içi)</td>
                            <td class="py-2 px-3 text-right text-orange-600 text-xs">
                                - {{ number_format($pnl['estimated_tax_try'], 0, ',', '.') }} ₺
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 font-bold text-gray-900 dark:text-white">Vergi Sonrası Net</td>
                            <td class="py-3 px-3 text-right font-bold text-xl {{ $pnl['after_tax_try'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ number_format($pnl['after_tax_try'], 0, ',', '.') }} ₺
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-filament::section>
        @else
        <x-filament::section>
            <x-slot name="heading">Yatırımcı Kar / Zarar</x-slot>
            <p class="text-sm text-gray-400 py-4 text-center">Yukarıdan bir yatırımcı seçin.</p>
        </x-filament::section>
        @endif

    </div>
</x-filament-panels::page>
