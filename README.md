 RENTRA
Housing & Renting Web Application
Product Requirements Document (PRD)
Version 1.0  |  April 2026  |  Takoradi, Ghana

Document Type
PRD
Version
1.0.0
Status
Draft
Date
April 2026
Product
Rentra
Market
Takoradi, GH
Stack
Laravel + HTML/CSS/JS
DB
MySQL (Relational)

Executive Summary
Rentra is a trusted, verified housing and rental web platform engineered for urban African markets, starting with Takoradi, Ghana. The platform connects verified landlords with verified tenants through a secure, mobile-first interface. It eliminates fraudulent listings, reduces friction in the property search journey, and brings transparency to an industry largely dominated by word-of-mouth and unverified intermediaries.

This PRD defines the complete product specification across five development phases: UI/UX design, database architecture, backend (Laravel), frontend (HTML/CSS/JS), and mobile extension.

Product Vision
Mission
Make renting safe, fast, and trustworthy for every person in urban Ghana and beyond.
Target Users
Urban tenants (18–45), verified landlords, property agents, system administrators.
Primary Market
Sekondi-Takoradi Metropolitan Assembly — Western Region, Ghana.
Revenue Model
Freemium listings + Premium featured placements + Booking commission (3–5%).
Key Differentiator
Government ID verification, escrow-based booking deposits, real-time in-app messaging.
Success Metrics
1,000 verified listings in 90 days; 500 monthly active users; < 0.5% fraud reports.

Stakeholders
Stakeholder
Role
Key Interest
Tenant
Primary user
Find safe, verified, affordable housing quickly
Landlord
Property lister
Reach qualified tenants, manage bookings
Admin
Platform operator
Approve listings, manage users, view analytics
Property Agent
Intermediary
List multiple properties on behalf of landlords


  STEP 1    UI / UX DESIGN
  Figma-style specifications — Mobile-first, White & Royal Blue, Trust-focused
1.1  Design System & Tokens
Primary Color
#1A4DC2  (Royal Blue) — CTA buttons, active states, links
Secondary Color
#102E7A  (Dark Blue) — Headers, footers, navigation bar
Accent Color
#F0A500  (Amber) — Badges, ratings, highlights, promotions
Background
#F4F6FA  (Light Gray) — Page backgrounds, card backgrounds
Surface
#FFFFFF  (White) — Cards, modals, input fields
Success
#1A8C4E  (Green) — Verified badges, success toasts
Error
#D63B3B  (Red) — Validation errors, alerts
Text Primary
#2D2D2D  (Near Black) — Headlines, body copy
Text Secondary
#555555  (Gray) — Labels, secondary copy
Border
#CCCCCC  (Light Gray) — Input borders, dividers

Typography
Font Family
Inter (Primary), System-UI fallback
H1 — Hero Title
Inter Bold, 48px / 56px, #102E7A
H2 — Section Title
Inter SemiBold, 32px / 40px, #1A4DC2
H3 — Card Title
Inter SemiBold, 20px / 28px, #2D2D2D
Body
Inter Regular, 16px / 24px, #555555
Caption / Label
Inter Medium, 13px / 18px, #888888
Button
Inter SemiBold, 15px, uppercase tracking

Component Inventory
Primary Button
Royal Blue bg, white text, 8px radius, 48px height, hover: darken 10%
Secondary Button
White bg, Royal Blue border + text, hover: Blue bg
Ghost Button
Transparent, underline on hover, used in navigation
Input Field
White bg, 1px #CCC border, 8px radius, blue focus ring 2px
Dropdown Select
Same as input + chevron icon, option list with hover state
Property Card
White card, shadow-sm, 12px radius, image top, details body, CTA footer
Verified Badge
Green pill '#1A8C4E', checkmark icon, 'Verified' label, 12px font
Search Bar
Full-width, 56px height, location + type dropdowns + search button
Avatar
Circular, 40px / 64px, fallback initials on blue background
Toast Notification
Fixed bottom-right, slide-in animation, 4s auto-dismiss
Modal / Drawer
Overlay blur backdrop, 400px max-width, close button top-right
Star Rating
5-star amber (#F0A500), half-star support, read-only & interactive

1.2  Page Layouts
Page 1 — Home Page
The Home page is the primary trust-building entry point. It must communicate safety, variety, and ease within the first 3 seconds.

SECTION A — Top Navigation Bar:
Left: Rentra logo (SVG wordmark, royal blue)
Center: Navigation links — Home | Listings | How It Works | About
Right: Language selector (EN/TWI) | Login button | Register button (filled royal blue)
Mobile: Hamburger menu collapses nav, sticky on scroll, transparent-to-solid transition on scroll

SECTION B — Hero Section:
Full-width, min-height 85vh, split layout: left 55% copy, right 45% image collage
Headline: 'Find Your Perfect Home in Accra' — Inter Bold 48px, Dark Blue
Subheadline: 'Browse 1,000+ verified listings. No scams, no agents fees, no stress.' — 18px gray
CTA Buttons: 'Browse Listings' (primary) | 'List Your Property' (secondary outline)
Trust indicators row: 'ID Verified' icon | '1,200+ Properties' | '4.8 ★ Avg Rating'
Background: subtle geometric pattern overlay, low opacity royal blue tint

SECTION C — Smart Search Bar:
Card-style, max-width 900px, centered, -40px overlap from hero bottom, shadow-lg
Fields: Location (typeahead dropdown with Accra neighborhoods) | Property Type (Studio/1BR/2BR/House/Office) | Price Range (dual slider) | Search button
Below search: Quick filter chips — 'Near Legon', 'Airport Residential', 'East Legon', 'Osu', 'Tema'

SECTION D — Featured Listings Grid:
Section header: 'Featured Properties' + 'View All →' link
3-column grid on desktop, 2-column on tablet, 1-column on mobile
Each card: hero image (16:9, lazy-loaded), verified badge overlay, title, location, price/month, bedrooms/bathrooms icons, favorite heart icon
Hover state: card lifts with shadow-lg transition (0.2s ease)
Skeleton loader shown while data fetches

SECTION E — How It Works:
3-step horizontal flow: 1. Search → 2. Book a Viewing → 3. Move In
Icon + number + title + 1-line description for each step
Soft royal blue background band (#EEF3FF)

SECTION F — Trust Section:
'Why Rentra?' — 4 feature cards: ID Verification | Escrow Deposits | Verified Landlords | 24/7 Support
Each card: icon (stroke style, royal blue), bold title, 2-line description

SECTION G — Testimonials:
Carousel: 3 testimonials visible, auto-play 5s, manual arrows
Each: avatar, name, neighborhood, star rating, 2-sentence quote

SECTION H — Footer:
4-column layout: Logo + tagline | Quick Links | Contact Info | Social Media
Dark navy background (#102E7A), white text, hover: amber
Bottom bar: Copyright | Privacy Policy | Terms of Use | Cookie Policy

Page 2 — Listings Page
Listings page combines smart filtering with a scannable property grid. Performance is critical — target < 1.5s to interactive.

Left sidebar (280px): sticky filters — Property Type checkboxes | Price slider | Bedrooms select | Bathrooms select | Amenities checkboxes (WiFi, Parking, Generator, Water) | Furnished toggle | Distance from landmark
'Apply Filters' button + 'Reset' link at sidebar bottom
Main content: results count + sort dropdown (Newest / Price ↑ / Price ↓ / Most Viewed) + view toggle (Grid/List)
Grid: 3 columns desktop, 2 tablet, 1 mobile. Card identical to home featured card.
List view: horizontal card — image left 200px, details right, price far right
Pagination: numbered + 'Load More' button option (infinite scroll on mobile)
Empty state: illustrated character + 'No properties match your filters. Try broadening your search.'
Map view toggle: side-by-side list + interactive map (Leaflet.js with OpenStreetMap), pins colored by price range

Page 3 — Property Details Page
Highest-intent page — must build maximum trust and move user toward booking or messaging.

Image gallery: hero image full-width, thumbnail strip below. Click opens fullscreen lightbox (keyboard navigable).
Property title, verified badge, location breadcrumb (Accra > East Legon > Boundary Road)
Price per month — large, royal blue, bold. Price breakdown link (utilities, service charge).
Key stats row: Bedrooms | Bathrooms | Area (sqft) | Furnished status | Available from date
Tabs navigation: Overview | Amenities | Location | Reviews | Landlord
Overview tab: full description, property rules, nearby landmarks
Amenities tab: icon grid — WiFi, Generator, Security, Parking, Water, A/C, DSTV, Pool
Location tab: embedded OpenStreetMap, neighborhood highlights, transit info
Reviews tab: aggregate rating donut chart, individual reviews with helpfulness vote
Landlord tab: profile card (verified ID badge), member since date, response rate, response time, other listings by landlord
Sticky right panel (desktop) / bottom sheet (mobile): Price | 'Request Viewing' primary button | 'Message Landlord' secondary | Favorite | Share
Similar properties carousel at page bottom

Page 4 — Chat Interface
Inspired by WhatsApp-style UI — familiar, fast, and functional.

Left panel (300px): conversation list — avatar, name, property thumbnail, last message preview, timestamp, unread badge
Active conversation highlighted with royal blue left border
Right panel: chat header (user avatar, name, property name, verified badge, online indicator)
Message bubbles: user = royal blue right-aligned; other = white left-aligned; timestamps below bubbles
Message types: text, image attachment, property card embed, booking request card
Input area: text field + emoji picker + attachment icon + send button (royal blue)
Typing indicator: animated 3-dot pulse
Read receipts: single tick (sent), double tick (delivered), blue double tick (read)
Empty state: 'Start a conversation by inquiring about a property from the listings page.'

Page 5 — Booking Page
Clear, guided booking flow with calendar, deposit info, and confirmation.

Step indicator: 3-step progress bar — 1. Select Date | 2. Review & Confirm | 3. Payment
Step 1: Calendar (month view), available dates white, unavailable gray-crossed, selected royal blue. Time slots shown for viewing appointments (9AM–5PM, 1hr slots).
Step 2: Booking summary card — property image, address, viewing date/time, landlord name, cancellation policy, refundable deposit amount
Step 3: Payment section — deposit amount highlighted, payment method selection (Mobile Money: MTN/Vodafone/AirtelTigo, Bank Transfer), terms checkbox, 'Confirm Booking' CTA
Post-confirmation: success animation (confetti), booking reference number, calendar add button, 'View My Bookings' link

Page 6 — User Dashboard
Bifurcated dashboard — same shell, different content based on role (Tenant / Landlord).

TENANT DASHBOARD:
Overview cards: Active Bookings | Saved Properties | Messages | Completed Viewings
My Bookings table: Property | Status (Pending/Confirmed/Completed) | Date | Actions
Saved Properties: compact grid of favorited listings
Message center link
Profile settings: Update personal info | Upload ID for verification | Change password | Notification preferences

LANDLORD DASHBOARD:
Overview stats: Total Listings | Active Bookings | Total Inquiries | Monthly Views (chart)
My Properties: table with image, title, status (Active/Pending/Paused), views, inquiries, actions (Edit/Pause/Delete)
Bookings management: incoming booking requests with Accept/Decline actions
Earnings section: booking deposit history, total earned
Verification status: green checkmark if verified, 'Complete Verification' CTA if not

Page 7 — Admin Panel
Sidebar navigation: Dashboard | Users | Properties | Bookings | Reviews | Verifications | Reports | Settings
Dashboard: KPI cards (Total Users, Total Listings, Bookings Today, Fraud Reports), line charts (registrations, bookings over 30 days)
Users table: searchable, filterable by role/status, actions (View Profile, Suspend, Delete)
Properties table: searchable, filter by status (Pending Approval/Active/Flagged), actions (Approve/Reject/Flag)
Verifications queue: submitted ID docs with image preview, Approve/Reject with reason
Reports: fraud/spam reports from users — property link, reporter, description, action buttons
All tables: sortable columns, export to CSV, pagination 25/50/100 per page


  STEP 2    DATABASE DESIGN
  Relational schema for Laravel + MySQL — Normalized, Scalable, Indexed
2.1  Entity-Relationship Overview
The database follows 3rd Normal Form (3NF) to eliminate redundancy while maintaining performance through strategic denormalization where necessary (e.g., property_type cached on bookings). Foreign key constraints enforce referential integrity.

Entity
Description
Key Relationships
users
All platform users (tenants, landlords, admins)
1-to-many with properties, bookings, messages, reviews
roles
Role definitions (tenant, landlord, admin, agent)
Many-to-many with users via role_user
properties
Property listings with full details
Belongs to users (landlord); 1-to-many with bookings, images, reviews
property_images
Images for each property
Many-to-1 with properties
property_amenities
Amenity tags linked to properties
Many-to-many with properties via amenity_property
bookings
Viewing appointments and rental bookings
Belongs to property and tenant user
messages
Chat messages between users
Belongs to conversation; many-to-1 with users
conversations
Chat thread between two users about a property
Belongs to property and two users
reviews
Tenant reviews of properties
Belongs to property and user; linked to booking
verifications
ID verification documents for users
1-to-1 with users
reports
Fraud/spam reports filed against listings
Belongs to property and reporting user
notifications
In-app notification queue
Belongs to user (recipient)
payments
Deposit and booking payment records
Belongs to booking and user

2.2  Relationships
users → properties
One-to-Many (a landlord has many properties)
users → bookings
One-to-Many (a tenant makes many bookings)
properties → bookings
One-to-Many (one property has many bookings)
users ↔ roles
Many-to-Many via role_user pivot table
properties ↔ amenities
Many-to-Many via amenity_property pivot table
users → conversations
Two foreign keys: user_one_id, user_two_id (initiator + receiver)
conversations → messages
One-to-Many (one conversation has many messages)
properties → reviews
One-to-Many; review also references booking_id for authenticity
users → verifications
One-to-One (each user has one verification record)
bookings → payments
One-to-One (each booking has one payment record)

2.3  SQL Schema (CREATE TABLE Statements)

users table
  CREATE TABLE users (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(120)  NOT NULL,
    email         VARCHAR(191)  NOT NULL UNIQUE,
    phone         VARCHAR(20)   NOT NULL,
    password      VARCHAR(255)  NOT NULL,
    avatar        VARCHAR(500)  NULL,
    is_verified   TINYINT(1)   DEFAULT 0,
    status        ENUM('active','suspended','pending') DEFAULT 'pending',
    email_verified_at TIMESTAMP NULL,
    remember_token    VARCHAR(100) NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status)
  );

properties table
  CREATE TABLE properties (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    landlord_id     BIGINT UNSIGNED NOT NULL,
    title           VARCHAR(200) NOT NULL,
    description     TEXT NOT NULL,
    property_type   ENUM('studio','1br','2br','3br','house','office','land') NOT NULL,
    price_monthly   DECIMAL(12,2) NOT NULL,
    price_annually  DECIMAL(12,2) NULL,
    bedrooms        TINYINT UNSIGNED DEFAULT 0,
    bathrooms       TINYINT UNSIGNED DEFAULT 0,
    area_sqft       DECIMAL(10,2) NULL,
    is_furnished    TINYINT(1) DEFAULT 0,
    address         VARCHAR(300) NOT NULL,
    city            VARCHAR(100) NOT NULL DEFAULT 'Accra',
    neighborhood    VARCHAR(100) NULL,
    latitude        DECIMAL(10,8) NULL,
    longitude       DECIMAL(11,8) NULL,
    status          ENUM('pending','active','paused','rejected') DEFAULT 'pending',
    is_featured     TINYINT(1) DEFAULT 0,
    view_count      INT UNSIGNED DEFAULT 0,
    available_from  DATE NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_city_neighborhood (city, neighborhood),
    INDEX idx_price (price_monthly),
    INDEX idx_type (property_type),
    FULLTEXT INDEX ft_search (title, description, address)
  );

bookings table
  CREATE TABLE bookings (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id     BIGINT UNSIGNED NOT NULL,
    tenant_id       BIGINT UNSIGNED NOT NULL,
    booking_ref     VARCHAR(20) NOT NULL UNIQUE,
    type            ENUM('viewing','rental') DEFAULT 'viewing',
    status          ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    viewing_date    DATE NULL,
    viewing_time    TIME NULL,
    deposit_amount  DECIMAL(12,2) DEFAULT 0.00,
    notes           TEXT NULL,
    cancelled_by    BIGINT UNSIGNED NULL,
    cancellation_reason TEXT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id)   REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_tenant (tenant_id),
    INDEX idx_property_date (property_id, viewing_date)
  );

conversations & messages tables
  CREATE TABLE conversations (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id  BIGINT UNSIGNED NOT NULL,
    user_one_id  BIGINT UNSIGNED NOT NULL,
    user_two_id  BIGINT UNSIGNED NOT NULL,
    last_message_at TIMESTAMP NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id)  REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_one_id)  REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_two_id)  REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_conversation (property_id, user_one_id, user_two_id)
  );
  
  CREATE TABLE messages (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id BIGINT UNSIGNED NOT NULL,
    sender_id       BIGINT UNSIGNED NOT NULL,
    body            TEXT NOT NULL,
    type            ENUM('text','image','booking_card','property_card') DEFAULT 'text',
    attachment_url  VARCHAR(500) NULL,
    is_read         TINYINT(1) DEFAULT 0,
    read_at         TIMESTAMP NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_conversation (conversation_id, created_at)
  );

reviews & verifications tables
  CREATE TABLE reviews (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id  BIGINT UNSIGNED NOT NULL,
    user_id      BIGINT UNSIGNED NOT NULL,
    booking_id   BIGINT UNSIGNED NOT NULL,
    rating       TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    title        VARCHAR(200) NULL,
    body         TEXT NULL,
    status       ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    UNIQUE KEY uq_review (user_id, booking_id)
  );
  
  CREATE TABLE verifications (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL UNIQUE,
    id_type         ENUM('ghana_card','passport','drivers_license','voter_id') NOT NULL,
    id_number       VARCHAR(50) NOT NULL,
    front_image     VARCHAR(500) NOT NULL,
    back_image      VARCHAR(500) NULL,
    selfie_image    VARCHAR(500) NULL,
    status          ENUM('pending','approved','rejected') DEFAULT 'pending',
    reviewed_by     BIGINT UNSIGNED NULL,
    rejection_reason TEXT NULL,
    submitted_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at     TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  );


  STEP 3    BACKEND DEVELOPMENT
  Laravel 11 — RESTful API, Role-Based Auth, Sanctum, Policy-Driven Security
3.1  Project Architecture
Framework
Laravel 11.x
Authentication
Laravel Sanctum (token-based SPA auth)
Authorization
Laravel Policies + Spatie/laravel-permission (roles/permissions)
File Storage
Laravel Storage + AWS S3 (production) / local (development)
Search
Laravel Scout + MySQL Fulltext (Meilisearch ready)
Queue
Laravel Horizon + Redis for async jobs (email, notifications)
Events
Laravel Events + Broadcasting (Pusher/Laravel Echo for real-time chat)
Testing
PHPUnit + Pest — unit, feature, and integration tests
API Format
JSON:API-inspired format — consistent envelope: {data, meta, errors}

3.2  Directory Structure
  app/
  ├── Http/
  │   ├── Controllers/Api/
  │   │   ├── AuthController.php
  │   │   ├── PropertyController.php
  │   │   ├── BookingController.php
  │   │   ├── MessageController.php
  │   │   ├── ReviewController.php
  │   │   ├── VerificationController.php
  │   │   └── Admin/
  │   │       ├── AdminUserController.php
  │   │       └── AdminPropertyController.php
  │   ├── Middleware/
  │   │   ├── EnsureUserIsVerified.php
  │   │   └── EnsureUserIsActive.php
  │   └── Requests/   (Form request validation classes)
  ├── Models/
  │   ├── User.php  Property.php  Booking.php
  │   ├── Message.php  Conversation.php  Review.php
  │   └── Verification.php  Payment.php  Report.php
  ├── Policies/
  │   ├── PropertyPolicy.php  BookingPolicy.php  ReviewPolicy.php
  ├── Events/  MessageSent.php  BookingStatusChanged.php
  ├── Listeners/ NotifyBookingParties.php
  ├── Jobs/     SendVerificationEmail.php  ProcessPropertyImages.php
  └── Services/
      ├── PropertySearchService.php
      └── PaymentService.php

3.3  API Route Definitions

Authentication Routes
  // routes/api.php
  Route::prefix('auth')->group(function () {
    Route::post('/register',          [AuthController::class, 'register']);
    Route::post('/login',             [AuthController::class, 'login']);
    Route::post('/forgot-password',   [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password',    [AuthController::class, 'resetPassword']);
    Route::post('/verify-email/{id}', [AuthController::class, 'verifyEmail']);
    Route::middleware('auth:sanctum')->group(function () {
      Route::post('/logout',           [AuthController::class, 'logout']);
      Route::get('/me',                [AuthController::class, 'me']);
      Route::put('/profile',           [AuthController::class, 'updateProfile']);
    });
  });

Property Routes
  Route::prefix('properties')->group(function () {
    Route::get('/',              [PropertyController::class, 'index']);    // Public listing
    Route::get('/{property}',   [PropertyController::class, 'show']);     // Public detail
    Route::middleware('auth:sanctum')->group(function () {
      Route::post('/',           [PropertyController::class, 'store']);    // Landlord only
      Route::put('/{property}',  [PropertyController::class, 'update']);   // Owner only
      Route::delete('/{property}',[PropertyController::class,'destroy']);  // Owner/Admin
      Route::post('/{property}/favorite', [PropertyController::class, 'toggleFavorite']);
      Route::post('/{property}/report',   [PropertyController::class, 'report']);
    });
  });

Bookings, Messages & Reviews Routes
  Route::middleware('auth:sanctum')->group(function () {
    // Bookings
    Route::apiResource('bookings', BookingController::class);
    Route::patch('/bookings/{booking}/confirm',  [BookingController::class, 'confirm']);
    Route::patch('/bookings/{booking}/cancel',   [BookingController::class, 'cancel']);
  
    // Messaging
    Route::get('/conversations',                 [MessageController::class, 'conversations']);
    Route::get('/conversations/{conversation}',  [MessageController::class, 'show']);
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'send']);
    Route::post('/properties/{property}/inquire',[MessageController::class, 'startConversation']);
  
    // Reviews
    Route::get('/properties/{property}/reviews', [ReviewController::class, 'index']);
    Route::post('/properties/{property}/reviews',[ReviewController::class, 'store']);
  
    // Verification
    Route::post('/verification/submit',          [VerificationController::class, 'submit']);
    Route::get('/verification/status',           [VerificationController::class, 'status']);
  });

Admin Routes
  Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard',              [AdminDashboardController::class, 'index']);
    Route::get('/users',                  [AdminUserController::class, 'index']);
    Route::patch('/users/{user}/suspend', [AdminUserController::class, 'suspend']);
    Route::get('/properties/pending',     [AdminPropertyController::class, 'pending']);
    Route::patch('/properties/{property}/approve', [AdminPropertyController::class, 'approve']);
    Route::patch('/properties/{property}/reject',  [AdminPropertyController::class, 'reject']);
    Route::get('/verifications/queue',    [AdminVerificationController::class, 'queue']);
    Route::patch('/verifications/{verification}/review', [AdminVerificationController::class, 'review']);
    Route::get('/reports',                [AdminReportController::class, 'index']);
  });

3.4  Sample API Response Formats
Property Listing Response
  {
    "data": {
      "id": 42,
      "title": "Modern 2-Bedroom Apartment in East Legon",
      "type": "2br",
      "price_monthly": 2500.00,
      "currency": "GHS",
      "bedrooms": 2,
      "bathrooms": 2,
      "is_furnished": true,
      "neighborhood": "East Legon",
      "city": "Accra",
      "status": "active",
      "is_verified": true,
      "images": [{"url": "https://cdn.rentra.app/props/42/hero.jpg", "is_primary": true}],
      "amenities": ["WiFi", "Parking", "Generator", "Security"],
      "landlord": { "id": 7, "name": "Kwame Asante", "is_verified": true, "rating": 4.8 },
      "rating_avg": 4.6,
      "review_count": 12,
      "available_from": "2026-05-01",
      "created_at": "2026-03-15T10:30:00Z"
    },
    "meta": { "request_id": "req_abc123", "timestamp": "2026-04-23T09:00:00Z" }
  }

Error Response Format
  {
    "errors": [
      { "code": "VALIDATION_ERROR", "field": "price_monthly", "message": "Price must be a positive number." },
      { "code": "VALIDATION_ERROR", "field": "title", "message": "Title is required." }
    ],
    "meta": { "request_id": "req_def456", "timestamp": "2026-04-23T09:01:00Z" }
  }

3.5  Security Best Practices
SQL Injection
Eloquent ORM + PDO prepared statements — raw queries forbidden
XSS Prevention
All user input sanitized via Laravel's `e()` helper; Content-Security-Policy headers
CSRF Protection
Laravel Sanctum CSRF cookie for SPA; API uses token headers (no cookies)
Rate Limiting
60 req/min public endpoints; 120/min authenticated; 10/min for auth attempts
File Uploads
MIME type validation, virus scanning via ClamAV integration, random filename generation
Password Policy
Bcrypt (cost 12); min 8 chars; have i been pwned check via API
Role Enforcement
Every sensitive route protected by Policy + Gate; never trust client-side role
Fake Listing Prevention
New listings require admin approval; verified badge only after ID verification
Data Encryption
Sensitive fields (ID numbers) encrypted at rest using Laravel Encryption
Audit Logging
All admin actions logged to audit_logs table with IP, user, action, timestamp


  STEP 4    FRONTEND DEVELOPMENT
  HTML5 + CSS3 + Vanilla JavaScript — Mobile-first, Accessible, Performant
4.1  Frontend Architecture
Approach
Multi-page application (MPA) — SSR-friendly, SEO optimized, no heavy framework dependency
CSS Strategy
BEM methodology + CSS Custom Properties (variables) for theming
JavaScript
Vanilla ES6+ modules — no jQuery; async/await for API calls
Bundler
Vite (Laravel's default) — fast dev server, ESM output, code splitting
Icons
Lucide Icons (SVG sprite) — 24px grid, stroke-based, consistent weight
Maps
Leaflet.js + OpenStreetMap tiles — lightweight, no API key required
Lazy Loading
Intersection Observer API for images; dynamic import() for heavy modules
Accessibility
WCAG 2.1 AA — semantic HTML, ARIA labels, keyboard navigation, skip links
Performance
Target: LCP < 2.5s, FID < 100ms, CLS < 0.1 on 3G connection

4.2  CSS Variable System
  :root {
    /* Brand Colors */
    --color-primary:       #1A4DC2;
    --color-primary-dark:  #102E7A;
    --color-primary-light: #D6E4FF;
    --color-accent:        #F0A500;
    --color-success:       #1A8C4E;
    --color-error:         #D63B3B;
  
    /* Neutral Colors */
    --color-bg:            #F4F6FA;
    --color-surface:       #FFFFFF;
    --color-text:          #2D2D2D;
    --color-text-muted:    #555555;
    --color-border:        #CCCCCC;
  
    /* Spacing Scale (8px base) */
    --space-1: 8px;   --space-2: 16px;  --space-3: 24px;
    --space-4: 32px;  --space-5: 40px;  --space-6: 48px;
    --space-8: 64px;  --space-12: 96px; --space-16: 128px;
  
    /* Border Radius */
    --radius-sm: 4px; --radius-md: 8px; --radius-lg: 12px; --radius-full: 9999px;
  
    /* Shadows */
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.12);
    --shadow-lg: 0 8px 24px rgba(0,0,0,0.16);
  
    /* Typography */
    --font-family:   'Inter', system-ui, sans-serif;
    --font-size-sm:  14px; --font-size-base: 16px;
    --font-size-lg:  18px; --font-size-xl: 24px;
    --font-size-2xl: 32px; --font-size-3xl: 48px;
  
    /* Transitions */
    --transition-fast: 150ms ease;
    --transition-base: 250ms ease;
    --transition-slow: 400ms ease;
  }

4.3  Key JavaScript Modules
Property Search Module (search.js)
  // search.js — debounced search with filter state management
  const state = { query: '', type: '', minPrice: 0, maxPrice: 10000, page: 1 };
  
  const debounce = (fn, delay) => {
    let timer;
    return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
  };
  
  async function fetchProperties(params) {
    const url = new URL('/api/properties', window.location.origin);
    Object.entries(params).forEach(([k, v]) => v && url.searchParams.set(k, v));
    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
    if (!res.ok) throw new Error('Search failed');
    return res.json();
  }
  
  const debouncedSearch = debounce(async () => {
    renderSkeleton();
    const { data } = await fetchProperties(state);
    renderPropertyGrid(data);
  }, 350);
  
  document.getElementById('search-input').addEventListener('input', (e) => {
    state.query = e.target.value;
    state.page  = 1;
    debouncedSearch();
  });

Chat Module (chat.js)
  // chat.js — real-time chat with Laravel Echo + Pusher
  import Echo from 'laravel-echo';
  import Pusher from 'pusher-js';
  
  window.Pusher = Pusher;
  const echo = new Echo({ broadcaster: 'pusher', key: window.PUSHER_KEY, cluster: 'eu' });
  
  function joinConversation(conversationId, userId) {
    echo.private(`conversation.${conversationId}`)
      .listen('MessageSent', (e) => {
        if (e.message.sender_id !== userId) appendMessage(e.message);
      })
      .listenForWhisper('typing', (e) => {
        showTypingIndicator(e.name);
      });
  }
  
  async function sendMessage(conversationId, body) {
    const res = await fetch(`/api/conversations/${conversationId}/messages`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${getToken()}` },
      body: JSON.stringify({ body })
    });
    const { data } = await res.json();
    appendMessage(data);
  }

4.4  Responsive Breakpoints
Breakpoint
Min Width
Columns
Key Changes
Mobile (default)
0px
1 col
Single column layout, bottom sheet modals, hamburger nav
Tablet (sm)
640px
2 col
2-column property grid, sidebar collapsed to top filter bar
Tablet L (md)
768px
2–3 col
3-column grid, filter sidebar visible, map view available
Desktop (lg)
1024px
3 col
Full sidebar + grid, sticky booking panel, desktop chat layout
Wide (xl)
1280px
4 col
4-column grid option, wider hero, more cards visible per row


  STEP 5    MOBILE APP EXTENSION
  Flutter — Cross-platform iOS & Android — API-first integration
5.1  Technology Recommendation
Flutter is recommended over React Native for this project due to superior rendering consistency across Android and iOS (critical for Ghana's fragmented Android device landscape), Dart's type safety, and hot reload performance during development.

Framework
Flutter 3.x (Dart)
State Management
Riverpod 2.x — scalable, testable, compile-time safe
HTTP Client
Dio — interceptors for auth tokens, retry logic, logging
Local Storage
flutter_secure_storage (tokens) + Hive (property cache)
Real-time Chat
pusher_channels_flutter package
Maps
flutter_map + OpenStreetMap (free, no API key)
Image Handling
cached_network_image — automatic caching, placeholder support
Push Notifications
Firebase Cloud Messaging (FCM)
Deep Linking
go_router — URL-based navigation, web URL parity

5.2  Navigation Flow
  AppRouter (go_router)
  ├── /              → SplashScreen (checks auth token)
  ├── /onboarding    → OnboardingFlow (3 screens, skip option)
  ├── /auth
  │   ├── /login     → LoginScreen
  │   └── /register  → RegisterScreen
  └── /app  (ShellRoute — bottom nav bar)
      ├── /home              → HomeScreen
      ├── /listings          → ListingsScreen
      │   └── /listings/:id  → PropertyDetailScreen
      │       └── /book/:id  → BookingScreen
      ├── /chat              → ConversationListScreen
      │   └── /chat/:id      → ChatScreen
      └── /profile           → ProfileScreen
          ├── /bookings      → MyBookingsScreen
          ├── /favourites    → FavouritesScreen
          └── /verification  → VerificationScreen

5.3  API Integration Pattern
  // api_service.dart — centralized Dio client with Riverpod
  final dioProvider = Provider<Dio>((ref) {
    final dio = Dio(BaseOptions(
      baseUrl: 'https://api.rentra.app/v1/',
      connectTimeout: const Duration(seconds: 10),
      receiveTimeout: const Duration(seconds: 15),
    ));
    dio.interceptors.add(AuthInterceptor(ref));   // Attach Bearer token
    dio.interceptors.add(RetryInterceptor(dio));   // 3 retries on 5xx
    dio.interceptors.add(LogInterceptor());         // Debug logging
    return dio;
  });
  
  // properties_repository.dart
  class PropertiesRepository {
    final Dio _dio;
    PropertiesRepository(this._dio);
  
    Future<List<Property>> getProperties(PropertyFilters filters) async {
      final response = await _dio.get('/properties', queryParameters: filters.toMap());
      return (response.data['data'] as List).map(Property.fromJson).toList();
    }
  }

5.4  Offline Strategy
Property Cache
Hive boxes cache last 50 viewed properties for 24 hours — readable offline
Search Results
Last search result cached locally; stale indicator shown when offline
Messages
Message queue: unsent messages stored locally, auto-send on reconnect
Images
cached_network_image stores decoded images in app cache directory
Optimistic UI
Favorites, booking requests show immediate UI update; rollback on API failure
Data Efficiency
All list endpoints support field selection (?fields=id,title,price) to minimize payload on 3G/4G


  ADDITIONAL REQUIREMENTS — Security, Scalability & Performance

Anti-Fraud & Trust Framework
Listing Verification Flow
Submit → Admin Review (24h SLA) → Approved/Rejected with reason. No listing goes live without approval.
Landlord Identity Check
Ghana Card / Passport / Voter ID required. Selfie liveness check. Manual review by admin.
Duplicate Detection
Cosine similarity on listing titles + GPS coordinates — flags suspiciously similar listings.
Image Reverse Search
Perceptual hashing (pHash) detects reused images from rejected/fraudulent listings.
Deposit Escrow
Booking deposits held in platform escrow; released to landlord only after tenant confirms viewing.
User Reputation Score
Composite score: review rating + booking completion rate + response time — shown on profile.
Report & Response SLA
Fraud reports reviewed within 4 hours. Flagged properties auto-paused pending review.

Infrastructure & Scalability
Hosting
DigitalOcean App Platform (scalable containers) or AWS EC2 + RDS + S3
CDN
Cloudflare — global CDN for static assets, DDoS protection, bot mitigation
Database Scaling
Read replicas for search queries; Redis caching for frequently viewed properties (TTL 5 min)
Queue Workers
Laravel Horizon with 3 worker processes — email, image processing, notifications
Database Indexing
FULLTEXT index on properties (title, description, address); composite indexes on filter columns
Image Optimization
Auto-convert uploads to WebP, generate 3 sizes (thumbnail 320px, medium 800px, large 1600px)
Monitoring
Laravel Telescope (dev) + Sentry (production errors) + Uptime Robot
Data Backups
Automated daily MySQL dumps to S3 with 30-day retention

Low-Data Optimization
WebP Images
60–80% smaller than JPEG with no perceptible quality loss — applied to all uploaded property images
Pagination
Default 12 items per page on web, 10 on mobile — avoid loading 100+ records at once
Field Selection
API supports sparse fieldsets: GET /properties?fields=id,title,price,images
HTTP/2
Multiplexed requests over single connection — reduces handshake overhead on mobile networks
Response Compression
gzip compression enabled at nginx level — reduces JSON payload by ~70%
Service Worker
Cache static assets (CSS, JS, fonts) — eliminates repeat downloads on return visits
Skeleton Screens
Instantly show layout with skeleton loaders — perceived performance improvement
Map Tiles
OpenStreetMap tiles cached by Leaflet; map only renders when Location tab is opened

Development Roadmap
Phase
Duration
Deliverable
Priority
Phase 0 — Setup
Week 1
Laravel project, MySQL schema, Git repo, CI/CD pipeline
Critical
Phase 1 — Auth & Users
Week 2
Registration, login, roles, email verification, profile
Critical
Phase 2 — Properties
Week 3–4
CRUD for properties, image upload, admin approval flow
Critical
Phase 3 — Bookings
Week 5
Booking flow, calendar, deposit, confirmation emails
High
Phase 4 — Messaging
Week 6
Real-time chat, conversation list, message notifications
High
Phase 5 — Reviews
Week 7
Review submission, moderation, rating aggregation
Medium
Phase 6 — Frontend
Week 8–10
All HTML/CSS/JS pages, responsive, API integration
Critical
Phase 7 — Admin Panel
Week 11
Admin dashboard, verifications queue, reports management
High
Phase 8 — Mobile
Week 12–16
Flutter app — all core screens, API integration, testing
Medium
Phase 9 — Launch
Week 17
Security audit, performance testing, beta with 50 users
Critical

Non-Functional Requirements
Category
Requirement
Target
Performance
Page load time
< 3s on 3G, < 1.5s on 4G LTE
Performance
API response time (P95)
< 300ms for read, < 500ms for write
Availability
System uptime SLA
99.5% monthly (< 3.6 hours downtime/month)
Security
OWASP Top 10
All vulnerabilities addressed before launch
Scalability
Concurrent users
Support 500 concurrent users without degradation
Accessibility
WCAG compliance
2.1 Level AA for all user-facing pages
Data
GDPR-adjacent compliance
User data deletion within 30 days of request
SEO
Core Web Vitals
LCP < 2.5s, FID < 100ms, CLS < 0.1
Mobile
App store ratings target
4.3+ on both App Store and Google Play

RENTRA — Housing & Renting Web Application PRD v1.0
Prepared April 2026 | Confidential | For Internal Development Use Only
