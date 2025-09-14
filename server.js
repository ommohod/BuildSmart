// server.js — Express static server + construction products API with diagnostics
const express = require('express');
const path = require('path');
const fs = require('fs');
const cors = require('cors');

const app = express();
const PORT = process.env.PORT || 3000;

const __root = __dirname;
const publicDir = path.join(__root, 'public');
const dataPath = path.join(__root, 'data', 'construction-products.json');

app.use(express.json());

// Serve frontend (same origin)
app.use(express.static(publicDir));

// Allow cross-origin for /api when frontend runs on another port during dev
app.use('/api', cors()); // safe in dev; tighten for prod if needed

// Health check to quickly verify the API is reachable
app.get('/api/health', (_req, res) => {
  res.json({ ok: true, time: new Date().toISOString() });
});

// Helpers
function safeLoadProducts() {
  try {
    if (!fs.existsSync(dataPath)) {
      console.error('[API] Data file missing:', dataPath);
      return { error: `Data file not found at ${dataPath}`, products: [] };
    }
    const raw = fs.readFileSync(dataPath, 'utf8');
    const json = JSON.parse(raw);
    if (!Array.isArray(json.products)) {
      console.error('[API] Invalid JSON shape: missing "products" array');
      return { error: 'Invalid data shape: expected { products: [] }', products: [] };
    }
    return { products: json.products };
  } catch (err) {
    console.error('[API] Failed reading data file:', err.message);
    return { error: err.message, products: [] };
  }
}

// API: list
app.get('/api/products', (req, res) => {
  const { products, error } = safeLoadProducts();
  if (error) return res.status(500).json({ error });
  res.json(products);
});

// API: details
app.get('/api/products/:id', (req, res) => {
  const { products, error } = safeLoadProducts();
  if (error) return res.status(500).json({ error });
  const item = products.find(p => String(p.id) === String(req.params.id));
  if (!item) {
    console.warn('[API] Not found id=', req.params.id);
    return res.status(404).json({ error: 'Not found' });
  }
  res.json(item);
});

// 404 handler (after all routes)
app.use((req, res) => {
  console.warn('[SERVER] 404:', req.method, req.originalUrl);
  res.status(404).send("Sorry, can't find that!");
});

app.listen(PORT, () => {
  console.log(`BuildSmart server running on http://localhost:${PORT}`);
  console.log('[SERVER] Public dir:', publicDir);
  console.log('[SERVER] Data path:', dataPath);
});
