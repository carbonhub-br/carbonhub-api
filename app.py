import os
from flask import Flask, request, jsonify, abort
from dotenv import load_dotenv

load_dotenv()

app = Flask(__name__)

# Load API key and emission factor from environment (configurable)
API_KEY = os.getenv("CH_API_KEY", "changeme_api_key_please_update")
# Default factor in tCO2 per MWh (example MCTI-ish). You can change via .env or an admin endpoint.
DEFAULT_FACTOR_TCO2_PER_MWH = float(os.getenv("CH_DEFAULT_FACTOR_TCO2_PER_MWH", "0.074"))

def check_api_key(req):
    # Accept API key via X-API-KEY header
    key = req.headers.get("X-API-KEY") or req.headers.get("x-api-key")
    return key == API_KEY

@app.route("/api/emissoes/energia", methods=["POST"])
def calcular_emissoes():
    if not check_api_key(request):
        return jsonify({"status":"error","message":"Unauthorized - invalid API key"}), 401

    data = request.get_json() or {}
    # Expect fields: companyId (opt), year, month, energy_kwh
    try:
        company_id = data.get("companyId")
        year = int(data.get("year"))
        month = int(data.get("month"))
        energy_kwh = float(data.get("energy_kwh"))
    except Exception as e:
        return jsonify({"status":"error","message":"Invalid or missing payload fields: year, month, energy_kwh"}), 400

    # Build period
    period = f"{year:04d}-{month:02d}"

    # Use factor from env or default
    factor_tco2_per_mwh = DEFAULT_FACTOR_TCO2_PER_MWH

    # Calculation: kWh -> MWh, then * factor (tCO2/MWh)
    emissions_tco2 = (energy_kwh / 1000.0) * factor_tco2_per_mwh

    response = {
        "status": "success",
        "companyId": company_id,
        "period": period,
        "energy_kwh": energy_kwh,
        "emission_factor_tco2_per_mwh": factor_tco2_per_mwh,
        "total_emissions_tco2": round(emissions_tco2, 6),
        "notes": "Factor configurable via CH_DEFAULT_FACTOR_TCO2_PER_MWH environment variable"
    }
    return jsonify(response), 200

@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status":"ok"}), 200

if __name__ == "__main__":
    port = int(os.getenv("PORT", "5000"))
    app.run(host="0.0.0.0", port=port, debug=True)
