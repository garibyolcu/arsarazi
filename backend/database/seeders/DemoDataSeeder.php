<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Investor;
use App\Models\Listing;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\PropertyOwnership;
use App\Models\PropertyPrice;
use App\Models\Province;
use App\Models\Transaction;
use App\Models\TransactionExpense;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@arsarazi.com')->first();

        // Danışman kullanıcı
        $consultant = User::firstOrCreate(
            ['email' => 'danisман@arsarazi.com'],
            [
                'name' => 'Mehmet Yılmaz',
                'password' => bcrypt('Danisман123!'),
                'role' => 'consultant',
                'phone' => '0532 111 22 33',
            ]
        );

        // İller
        $ankara = Province::where('name', 'Ankara')->first();
        $antalya = Province::where('name', 'Antalya')->first();
        $izmir = Province::where('name', 'İzmir')->first();
        $konya = Province::where('name', 'Konya')->first();

        $cankaya = District::where('name', 'Çankaya')->where('province_id', $ankara->id)->first();
        $kecioren = District::where('name', 'Keçiören')->where('province_id', $ankara->id)->first();
        $serik = District::where('name', 'Serik')->where('province_id', $antalya->id)->first();
        $selcuk = District::where('name', 'Selçuk')->where('province_id', $izmir->id)->first();

        // Yatırımcılar
        $ahmet = Investor::firstOrCreate(
            ['national_id' => '12345678901'],
            [
                'first_name' => 'Ahmet',
                'last_name' => 'Kaya',
                'phone' => '0532 100 20 30',
                'email' => 'ahmet.kaya@example.com',
                'notes' => 'Ankara ve Antalya bölgesine yatırım yapmak istiyor.',
                'created_by' => $admin->id,
            ]
        );

        $fatma = Investor::firstOrCreate(
            ['national_id' => '98765432109'],
            [
                'first_name' => 'Fatma',
                'last_name' => 'Demir',
                'phone' => '0533 200 30 40',
                'email' => 'fatma.demir@example.com',
                'created_by' => $admin->id,
            ]
        );

        $ali = Investor::firstOrCreate(
            ['national_id' => '11122233344'],
            [
                'first_name' => 'Ali',
                'last_name' => 'Şahin',
                'phone' => '0544 300 40 50',
                'created_by' => $admin->id,
            ]
        );

        // ─── Gayrimenkul 1: Ankara / Çankaya Arsası ───
        $prop1 = Property::firstOrCreate(
            ['ada' => '1205', 'parsel' => '18'],
            [
                'area_m2' => 650.00,
                'province_id' => $ankara->id,
                'district_id' => $cankaya?->id,
                'property_type' => 'arsa',
                'zoning_status' => 'imarlı',
                'zoning_details' => [
                    'kat_adedi' => 4,
                    'taks' => 0.35,
                    'kaks' => 1.40,
                    'yapi_nizami' => 'Ayrık Nizam',
                    'kullanim_amaci' => 'Konut',
                ],
                'description' => 'Çankaya merkeze 5 dakika mesafede, köşe parselde imarlı arsa. Çevre yapılaşması tamamlanmış, imar planına göre 4 katlı yapı inşa edilebilir.',
                'source_type' => 'oz_portfoy',
                'portfolio_status' => 'aktif',
                'is_published' => true,
                'created_by' => $admin->id,
            ]
        );

        PropertyPrice::firstOrCreate(
            ['property_id' => $prop1->id, 'effective_date' => '2024-01-15'],
            [
                'price_try' => 3500000,
                'price_usd' => 115000,
                'price_eur' => 106000,
                'price_gold_gram' => 1820,
                'price_per_m2_try' => 5384,
                'rates_snapshot' => ['usd_try' => 30.43, 'eur_try' => 33.02],
                'notes' => 'Piyasa değerleme',
                'created_by' => $admin->id,
            ]
        );
        PropertyPrice::firstOrCreate(
            ['property_id' => $prop1->id, 'effective_date' => '2024-09-01'],
            [
                'price_try' => 4200000,
                'price_usd' => 120000,
                'price_eur' => 110000,
                'price_gold_gram' => 1950,
                'price_per_m2_try' => 6461,
                'rates_snapshot' => ['usd_try' => 35.0, 'eur_try' => 38.18],
                'notes' => 'Güncelleme',
                'created_by' => $admin->id,
            ]
        );

        PropertyOwnership::firstOrCreate(
            ['property_id' => $prop1->id, 'investor_id' => $ahmet->id],
            [
                'share_percentage' => 100.00,
                'ownership_type' => 'tam',
                'acquired_date' => '2022-03-10',
            ]
        );

        $listing1 = Listing::firstOrCreate(
            ['slug' => 'ankara-cankaya-imarlı-arsa-650m2'],
            [
                'property_id' => $prop1->id,
                'title' => 'Ankara Çankaya\'da İmarlı Köşe Arsa 650 m²',
                'excerpt' => 'Çankaya merkeze yakın, köşe parselde 4 katlı inşaat izinli imarlı arsa.',
                'description' => '<p>Ankara Çankaya\'nın en değerli lokasyonlarından birinde, <strong>650 m²</strong> köşe imarlı arsa. Çevre yapılaşması tamamlanmış, ulaşım altyapısı mükemmel.</p><p>İmar durumu: 4 kat, TAKS 0.35, KAKS 1.40, ayrık nizam konut.</p>',
                'asking_price_try' => 4200000,
                'is_active' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(10),
                'created_by' => $admin->id,
            ]
        );

        // ─── Gayrimenkul 2: Antalya / Serik Tarla ───
        $prop2 = Property::firstOrCreate(
            ['ada' => '320', 'parsel' => '5'],
            [
                'area_m2' => 8400.00,
                'province_id' => $antalya->id,
                'district_id' => $serik?->id,
                'property_type' => 'tarla',
                'zoning_status' => 'imarsiz',
                'description' => 'Serik ilçesinde, ana yola cepheli, sulama kanalına yakın tarla. Turizm bölgesine yakınlığı nedeniyle yatırım potansiyeli yüksek.',
                'source_type' => 'oz_portfoy',
                'portfolio_status' => 'aktif',
                'is_published' => true,
                'created_by' => $consultant->id,
            ]
        );

        PropertyPrice::firstOrCreate(
            ['property_id' => $prop2->id, 'effective_date' => '2024-06-01'],
            [
                'price_try' => 1680000,
                'price_usd' => 48000,
                'price_eur' => 44000,
                'price_gold_gram' => 780,
                'price_per_m2_try' => 200,
                'rates_snapshot' => ['usd_try' => 35.0, 'eur_try' => 38.18],
                'created_by' => $consultant->id,
            ]
        );

        PropertyOwnership::firstOrCreate(
            ['property_id' => $prop2->id, 'investor_id' => $fatma->id],
            ['share_percentage' => 60, 'ownership_type' => 'hisseli', 'acquired_date' => '2023-08-15']
        );
        PropertyOwnership::firstOrCreate(
            ['property_id' => $prop2->id, 'investor_id' => $ali->id],
            ['share_percentage' => 40, 'ownership_type' => 'hisseli', 'acquired_date' => '2023-08-15']
        );

        $listing2 = Listing::firstOrCreate(
            ['slug' => 'antalya-serik-ana-yol-cepheli-tarla-8400m2'],
            [
                'property_id' => $prop2->id,
                'title' => 'Antalya Serik\'te Ana Yola Cepheli Tarla 8.400 m²',
                'excerpt' => 'Serik ilçesinde yatırımlık tarla. Turizm bölgesine yakın, ana yol cepheli.',
                'description' => '<p>Antalya Serik ilçesinde <strong>8.400 m²</strong> tarla. Ana yola cephesi mevcut, sulama kanalına 200m mesafe.</p><p>Bölgede güçlü turizm yatırımları devam etmekte olup <em>değer artış potansiyeli yüksek.</em></p>',
                'asking_price_try' => 1680000,
                'is_active' => true,
                'is_featured' => false,
                'published_at' => Carbon::now()->subDays(5),
                'created_by' => $consultant->id,
            ]
        );

        // ─── Gayrimenkul 3: İzmir / Selçuk Dükkanı ───
        $prop3 = Property::firstOrCreate(
            ['ada' => '88', 'parsel' => '12'],
            [
                'area_m2' => 120.00,
                'province_id' => $izmir->id,
                'district_id' => $selcuk?->id,
                'property_type' => 'dükkan',
                'zoning_status' => 'imarlı',
                'description' => 'Efes Antik Kenti yakınında, turist güzergahında dükkan. Kira getirisi yüksek.',
                'source_type' => 'oz_portfoy',
                'portfolio_status' => 'aktif',
                'is_published' => true,
                'created_by' => $admin->id,
            ]
        );

        PropertyPrice::firstOrCreate(
            ['property_id' => $prop3->id, 'effective_date' => '2024-04-01'],
            [
                'price_try' => 2800000,
                'price_usd' => 80000,
                'price_eur' => 73000,
                'price_gold_gram' => 1300,
                'price_per_m2_try' => 23333,
                'rates_snapshot' => ['usd_try' => 35.0, 'eur_try' => 38.18],
                'created_by' => $admin->id,
            ]
        );

        $listing3 = Listing::firstOrCreate(
            ['slug' => 'izmir-selcuk-efes-yakininda-dukkan-120m2'],
            [
                'property_id' => $prop3->id,
                'title' => 'İzmir Selçuk\'ta Efes Yakınında Dükkan 120 m²',
                'excerpt' => 'Efes Antik Kenti turist güzergahında, kira getirili dükkan.',
                'description' => '<p>İzmir Selçuk\'ta Efes Antik Kenti\'ne 1 km mesafede ticari dükkan. <strong>Yüksek turist trafiği</strong>, çevre dükkanlar düzenli kira geliri elde etmekte.</p>',
                'asking_price_try' => 2800000,
                'is_active' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(3),
                'created_by' => $admin->id,
            ]
        );

        // ─── İşlem: Prop3 için geçmiş alım kaydı ───
        $tx = Transaction::firstOrCreate(
            ['property_id' => $prop3->id, 'transaction_type' => 'alim', 'transaction_date' => '2021-06-15'],
            [
                'buyer_investor_id' => $ahmet->id,
                'seller_name_manual' => 'Mustafa Öztürk (3. şahıs)',
                'actual_price_try' => 900000,
                'deed_price_try' => 750000,
                'actual_price_usd' => 103448,
                'actual_price_eur' => 86538,
                'rates_snapshot' => ['usd_try' => 8.70, 'eur_try' => 10.40],
                'notes' => '2021 alımı, iyi fiyata alındı.',
                'handled_by' => $consultant->id,
            ]
        );

        TransactionExpense::firstOrCreate(
            ['transaction_id' => $tx->id, 'expense_type' => 'tapu_harci'],
            ['amount_try' => 37500, 'paid_to' => 'Tapu Müdürlüğü', 'expense_date' => '2021-06-15']
        );
        TransactionExpense::firstOrCreate(
            ['transaction_id' => $tx->id, 'expense_type' => 'komisyon'],
            ['amount_try' => 18000, 'paid_to' => 'ArsaRazi', 'expense_date' => '2021-06-15']
        );

        $this->command->info('Demo verisi başarıyla eklendi!');
        $this->command->info('  • 3 Gayrimenkul');
        $this->command->info('  • 3 Yatırımcı');
        $this->command->info('  • 3 Aktif İlan (2 Öne Çıkan)');
        $this->command->info('  • 1 İşlem + Masraflar');
    }
}
