// Print the current USD/IQD market rate for Baghdad. Node 18 or newer, no packages needed.
const base = process.env.PASHA_API_URL ?? "https://pashadollar.com";
const res = await fetch(`${base}/v1/rates?city=baghdad`, {
  headers: { "X-API-Key": process.env.PASHA_API_KEY },
});
if (!res.ok) throw new Error(`HTTP ${res.status}: ${await res.text()}`);
const r = await res.json();
console.log(`${r.city}: buy ${r.buy}, sell ${r.sell} IQD per ${r.unit} (${r.updated_at})`);
