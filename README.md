# Carbon Hub - Emissions API (Energy) - Package

## Overview
This package contains a simple Flask API to calculate monthly energy emissions (tCO2) and a WordPress PHP integration snippet to call the API server-to-server.

The API endpoint:
POST /api/emissoes/energia

Payload (JSON):
{
  "companyId": "C001",       // optional
  "year": 2025,              // required
  "month": 1,                // required (1-12)
  "energy_kwh": 12500        // required (kWh)
}

Response (JSON):
{
  "status":"success",
  "companyId": "...",
  "period":"2025-01",
  "energy_kwh": 12500,
  "emission_factor_tco2_per_mwh": 0.074,
  "total_emissions_tco2": 0.925
}

## Files
- app.py                : Flask application
- requirements.txt      : Python dependencies
- .env.example          : Example environment variables
- wp-integration.php    : WordPress integration snippet (shortcode + server-side call)
- README.md             : This file

## Quickstart (local)
1. Create a virtualenv and install:
   python -m venv venv
   source venv/bin/activate
   pip install -r requirements.txt

2. Copy .env.example to .env and update:
   cp .env.example .env
   # edit .env -> set CH_API_KEY and CH_DEFAULT_FACTOR_TCO2_PER_MWH as needed

3. Run locally:
   python app.py

4. Test with curl:
   curl -X POST http://127.0.0.1:5000/api/emissoes/energia \
     -H "Content-Type: application/json" \
     -H "X-API-KEY: changeme_api_key_please_update" \
     -d '{"year":2025,"month":1,"energy_kwh":12500}'

## Deploy hints
- Deploy to Render, Railway, Fly or any provider that supports Python/Flask.
- Ensure environment variables are set on the platform (CH_API_KEY, CH_DEFAULT_FACTOR_TCO2_PER_MWH).
- Use HTTPS and configure domain (e.g. https://api.carbonhub.com.br) with proper DNS & SSL.
- For production, set a secure CH_API_KEY value and consider additional rate-limiting and logging.

## WordPress integration
- Add `wp-integration.php` code into a small plugin or your theme's functions.php.
- Save the API key in WP options: `update_option('ch_api_key', 'YOUR_REAL_KEY');`
- Use shortcode [ch_emissions_form] to render a simple form for testing.

## Next steps (recommended)
- Add versioned emission factors (per country, region and period) stored in DB.
- Add admin endpoints to manage factors.
- Add request logging and storage of calculations (database).
- Add OpenAPI/Swagger docs and examples (curl, python, node).
