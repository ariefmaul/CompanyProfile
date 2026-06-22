# TODO — Jo-Anna Company Profile CMS (Laravel 13)

## Step 0 — Plan confirmation
- [x] Confirm implementation order

## Step 1 — Foundation (Laravel 13 best practices)
- [ ] Create admin route group + middleware
- [ ] Ensure Spatie Permission is wired (roles/permissions + seeder)
- [ ] Add ActivityLog baseline + helpers

## Step 2 — Database schema (core CMS tables)
- [ ] Create migrations for:
  - [ ] settings, website_sections
  - [ ] hero_sections
  - [ ] company_profiles, visions, missions, histories, logo_philosophies
  - [ ] product_categories, products, product_features, product_galleries
  - [ ] services
  - [ ] portfolios, portfolio_galleries
  - [ ] team_members, testimonials
  - [ ] contact_settings
  - [ ] seo_settings
  - [ ] activity_logs
- [ ] Integrate media handling (prefer Spatie Media Library tables)

## Step 3 — Models + relationships
- [ ] Create Eloquent models for each CMS module
- [ ] Add relationships (belongsTo/hasMany/many-to-many)

## Step 4 — Admin CRUD skeleton
- [ ] Create admin layout (sidebar + top bar)
- [ ] Create CRUD controllers + FormRequest validation + Policy checks

## Step 5 — Frontend integration (remove hardcoding)
- [ ] Replace navbar/footer + pages to use DB-driven data
- [ ] Implement homepage builder (hero)
- [ ] Implement section toggles
- [ ] Implement dynamic theme settings
- [ ] Implement SEO meta injection

## Step 6 — Polishing
- [ ] Seed default settings/sections
- [ ] Add tests (at least smoke)
- [ ] Run migrations and verify end-to-end

