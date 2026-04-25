# ArsArazi - Gayrimenkul Yönetim Sistemi (ERP)

## 1. Proje Amacı
ArsArazi, gayrimenkul ofisimiz için geliştirilecek kapsamlı bir platformdur.
*   **Web:** Müşterilerin arsa/arazi ilanlarını görebileceği vitrin.
*   **CRM:** Portföy yönetimi, müşteri iletişimi ve satış süreçleri.
*   **Veri:** Tapu, ada, parsel, vekalet ve sözleşme detaylarının takibi.
*   **Finans:** Gelir-gider, fatura ve komisyon takipleri.

## 2. İki Aşamalı Gelişim Planı

### FAZ 1: Omurga & Vitrin (MVP)
Şu an odaklanılan aşama. Hızla yayına alıp operasyonel yükü hafifletmek amaçlanır.
1.  **Teknik Altyapı:** Monorepo (Turborepo), Next.js, Tailwind, PostgreSQL, Prisma.
2.  **Web Vitrin:** Responsive site, Arama & Filtreleme, Harita entegrasyonu (Leaflet/Mapbox), İlan Detayları.
3.  **Temel CRM:** İlan CRUD (Ekle/Düzenle/Sil), Müşteri Listesi, Kullanıcı Yönetimi (Admin/Satıcı).
4.  **Güvenlik:** Auth sistemi (Session/Role).

### FAZ 2: Kurumsal Sinir Sistemi
Ofis operasyonlarını tam otomatik hale getirecek gelişmiş modüller.
1.  **Doküman Yönetimi (DMS):** Tapu, Vekalet, Sözleşme saklama ve OCR entegrasyonu.
2.  **Gelişmiş Satış Modülü:**
    *   Tapu devir kayıtları (Gerçek vs Tapu Bedeli).
    *   Malikler ve Hisseler.
    *   TKGM Entegrasyonu (Ada/Parsel sorgulama).
3.  **Finans & Ofis:**
    *   Gelir-Gider takibi, Fatura kayıtları.
    *   Döviz verileri (Otomatik çekim).
4.  **Analitik:** Dashboardlar ve raporlar.

## 3. Teknoloji Stack (Faz 1)
*   **Framework:** Next.js 14 (App Router), React 18, TypeScript.
*   **Styling:** TailwindCSS, Shadcn/UI.
*   **Veritabanı:** PostgreSQL (Supabase/Railway önerisi).
*   **ORM:** Prisma ORM.
*   **Auth:** NextAuth veya Lucia.

## 4. Tasarım Dili (Brand)
Logodan çıkarılan renkler:
*   **Mavi (Kurumsal):** `#1e40af`
*   **Yeşil (Arsa/Doğa):** `#16a34a`
*   **Sarı (Değer/Vurgu):** `#eab300`
*   **Font:** Inter veya Plus Jakarta Sans (Temiz, modern sans-serif).
