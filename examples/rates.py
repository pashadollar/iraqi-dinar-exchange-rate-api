"""Print the current USD/IQD market rate for every place in Iraq. Python 3, no packages needed."""
import json
import os
import urllib.request

req = urllib.request.Request(
    os.environ.get("PASHA_API_URL", "https://pashadollar.com") + "/v1/rates",
    headers={"X-API-Key": os.environ["PASHA_API_KEY"], "User-Agent": "pasha-dollar-api-example/1"},
)
with urllib.request.urlopen(req, timeout=10) as res:
    for r in json.load(res)["rates"]:
        print(f"{r['city']:<14} buy {r['buy']:>9,}  sell {r['sell']:>9,}  IQD per {r['unit']}")
