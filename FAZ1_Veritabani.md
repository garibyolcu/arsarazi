# ArsArazi - Faz 1: Veritabanı Şeması

## Modeller

### 1. Kullanıcılar (Users)
Ofis personeli ve yöneticiler için.
*   `id`: UUID
*   `name`: String
*   `email`: String (Unique)
*   `passwordHash`: String
*   `role`: Enum (ADMIN, SALES_AGENT)
*   `createdAt`: DateTime

### 2. İlanlar (Listings)
Portföydeki arsalar ve araziler.
*   `id`: UUID
*   `title`, `description`: String
*   `type`: Enum (ARSA, ARAZI, TARLA, BAG, BAHCE)
*   `price`, `pricePerSqm`: Decimal
*   `area`: Decimal (m²)
*   `status`: Enum (AKTIF, REZERVE, SATILDI, PASIF)
*   `createdAt`: DateTime

### 3. Adres & Konum
*   `id`: UUID
*   `listingId`: Relation (1:1)
*   `province`, `district`, `neighborhood`: String
*   `ada`, `parsel`: String (İleride TKGM entegrasyonu için)
*   `latitude`, `longitude`: Decimal
*   `boundaryPolygon`: Json (Basit geometri veya GeoJSON)

### 4. Müşteriler (Customers)
*   `id`: UUID
*   `name`, `email`, `phone`: String
*   `notes`: String
*   `source`: String (WEB_FORM, TELEFON, YURUYEN)
*   `createdAt`: DateTime

### 5. Medya (Media)
İlanlara ait görseller.
*   `id`: UUID
*   `listingId`: Relation
*   `url`: String
*   `cover`: Boolean
*   `createdAt`: DateTime
