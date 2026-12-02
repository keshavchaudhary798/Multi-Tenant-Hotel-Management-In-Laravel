# Production Deployment Checklist

This checklist ensures your Laravel multitenant Hotel PMS is production-ready before deployment.

## 🔐 Security Fixes Completed

- [x] Removed `.env` from git tracking
- [x] Replaced insecure curl calls with Laravel HTTP client
- [x] Enabled SSL verification for API calls
- [x] Added authorization policies to controllers
- [x] Added rate limiting to API endpoints (10 req/min)
- [x] Enabled session encryption
- [x] Added strict session configuration

## 🗄️ Database & Data Integrity

- [x] Added soft deletes to Booking model
- [x] Added soft deletes to Invoice model
- [x] Added database indexes for query performance
- [x] Implemented database transactions for multi-step operations
- [x] Added comprehensive input validation

## ✅ Code Quality Improvements

- [x] Created form request classes for validation
- [x] Implemented authorization policies
- [x] Added pagination to index routes
- [x] Replaced hardcoded configurations with env vars
- [x] Created billing configuration file
- [x] Added basic test coverage for bookings

## 📋 Pre-Deployment Tasks

### Environment Setup
- [ ] Copy `.env.example` to `.env`
- [ ] Generate application key: `php artisan key:generate`
- [ ] Set `APP_DEBUG=false` in production
- [ ] Configure database credentials securely
- [ ] Set up GEMINI_API_KEY with valid key
- [ ] Configure TAX_RATE and CURRENCY settings
- [ ] Set SESSION_ENCRYPT=true

### Database Setup
- [ ] Run migrations: `php artisan migrate`
- [ ] Run tenant migrations: `php artisan tenants:migrate`
- [ ] Verify all tables created successfully
- [ ] Test database backups

### Security Configuration
- [ ] Enable HTTPS only (set `FORCE_HTTPS` or use force redirect middleware)
- [ ] Configure CORS if needed
- [ ] Set security headers (HSTS, CSP, X-Frame-Options)
- [ ] Configure firewall rules
- [ ] Set up rate limiting rules
- [ ] Enable CSRF protection (verify `validateCsrfTokens` in bootstrap/app.php)

### Application Setup
- [ ] Run tests: `php artisan test`
- [ ] Clear cache: `php artisan view:clear && php artisan route:clear && php artisan cache:clear`
- [ ] Publish assets: `npm run build`
- [ ] Verify file permissions (storage/ and bootstrap/cache/)

### Monitoring & Logging
- [ ] Set up error tracking (Sentry, Rollbar, etc.)
- [ ] Configure centralized logging
- [ ] Set up performance monitoring (New Relic, Datadog, etc.)
- [ ] Configure log rotation
- [ ] Set up database monitoring
- [ ] Enable query logging (for troubleshooting)

### Backup & Recovery
- [ ] Set up automated database backups
- [ ] Test backup restoration
- [ ] Document disaster recovery procedures
- [ ] Set up off-site backup storage

### Third-Party Services
- [ ] Verify Gemini API key is valid
- [ ] Test AI Chat functionality
- [ ] Configure email service (SMTP)
- [ ] Test email delivery
- [ ] Set up any required webhooks

### Testing
- [ ] Run full test suite: `php artisan test`
- [ ] Manual smoke test of critical flows:
  - [ ] User registration and login
  - [ ] Create a booking
  - [ ] Generate an invoice
  - [ ] AI Chat functionality
  - [ ] Multi-tenant isolation (test on different domains)
- [ ] Load testing with realistic user volumes
- [ ] Security scanning (OWASP)

### Documentation
- [ ] Document deployment procedures
- [ ] Document rollback procedures
- [ ] Create troubleshooting guide
- [ ] Document API endpoints and authentication
- [ ] Maintain runbooks for common issues

### Infrastructure
- [ ] Configure web server (Nginx/Apache)
- [ ] Set up SSL certificates
- [ ] Configure CDN (if applicable)
- [ ] Set up load balancing (if applicable)
- [ ] Configure database replication (if applicable)
- [ ] Set up auto-scaling policies

### Team Communication
- [ ] Notify team of deployment
- [ ] Create incident response plan
- [ ] Ensure 24/7 on-call rotation
- [ ] Set up communication channels for alerts

## 🚀 Deployment

```bash
# Connect to production server
ssh production

# Pull latest code
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader

# Run migrations (with backup first!)
php artisan migrate --force

# Run tenant migrations
php artisan tenants:migrate

# Clear all caches
php artisan config:clear
php artisan view:clear
php artisan route:clear
php artisan cache:clear

# Rebuild autoloader
composer dump-autoload --optimize

# Restart PHP-FPM (or your application server)
sudo systemctl restart php-fpm
```

## 🔍 Post-Deployment Verification

- [ ] Verify application loads without errors
- [ ] Check error logs for issues
- [ ] Monitor system resources (CPU, memory, disk)
- [ ] Verify database backups completed
- [ ] Test critical user flows
- [ ] Monitor error tracking dashboard
- [ ] Verify logging is operational

## 📊 Ongoing Monitoring

### Daily
- [ ] Check error logs
- [ ] Monitor application performance
- [ ] Verify backups completed

### Weekly
- [ ] Review error trends
- [ ] Check database performance
- [ ] Review security logs
- [ ] Verify all integrations working

### Monthly
- [ ] Security audit
- [ ] Performance analysis
- [ ] Capacity planning
- [ ] Update dependencies (carefully)
- [ ] Review and update documentation

## ⚠️ Known Issues to Address

Refer to `PRODUCTION_REVIEW.md` for:
- Remaining authorization policies needed
- Additional test coverage areas
- Performance optimization opportunities
- DevOps and scaling considerations

## 🔗 Related Documentation

- See `project_map.md` for project structure
- See `PRODUCTION_REVIEW.md` for detailed audit
- See `.env.example` for all configuration options
