<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Procurement Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #3b82f6;
      --primary-dark: #1d4ed8;
      --secondary: #64748b;
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --light: #f8fafc;
      --dark: #1e293b;
      --border: #e2e8f0;
      --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    
    body {
      font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
      background-color: #f1f5f9;
      color: var(--dark);
      line-height: 1.5;
      padding: 0;
    }
    
    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 20px;
    }
    
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--border);
    }
    
    .header-left h1 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 4px;
    }
    
    .header-left .muted {
      color: var(--secondary);
      font-size: 14px;
    }
    
    .toolbar {
      display: flex;
      gap: 12px;
      align-items: center;
      flex-wrap: wrap;
    }
    
    .toolbar label {
      display: flex;
      flex-direction: column;
      font-size: 14px;
      font-weight: 500;
    }
    
    input[type="date"] {
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: white;
      font-size: 14px;
      margin-top: 4px;
    }
    
    button {
      padding: 10px 16px;
      border-radius: 8px;
      border: none;
      background: var(--primary);
      color: white;
      cursor: pointer;
      font-weight: 500;
      font-size: 14px;
      transition: all 0.2s;
      align-self: flex-end;
    }
    
    button:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
    }
    
    .grid {
      display: grid;
      gap: 20px;
      grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
    }
    
    .card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: var(--card-shadow);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    .card h3 {
      margin: 0 0 16px;
      font-size: 18px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .card h3::before {
      content: '';
      display: block;
      width: 4px;
      height: 20px;
      background: var(--primary);
      border-radius: 2px;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 16px;
      font-size: 14px;
    }
    
    th, td {
      border-bottom: 1px solid var(--border);
      padding: 10px 12px;
      text-align: left;
    }
    
    th {
      font-weight: 600;
      color: var(--secondary);
      font-size: 13px;
    }
    
    .muted {
      color: var(--secondary);
      font-size: 13px;
    }
    
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
    }
    
    .card-actions {
      display: flex;
      gap: 8px;
    }
    
    .card-actions button {
      background: transparent;
      color: var(--secondary);
      border: 1px solid var(--border);
      padding: 6px 10px;
      font-size: 12px;
    }
    
    .card-actions button:hover {
      background: var(--light);
      color: var(--dark);
      transform: none;
    }
    
    .chart-container {
      position: relative;
      height: 300px;
      margin-bottom: 16px;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }
    
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 16px;
      box-shadow: var(--card-shadow);
      display: flex;
      flex-direction: column;
    }
    
    .stat-value {
      font-size: 24px;
      font-weight: 700;
      margin: 8px 0 4px;
    }
    
    .stat-label {
      font-size: 14px;
      color: var(--secondary);
    }
    
    .stat-change {
      font-size: 12px;
      margin-top: 4px;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    
    .positive {
      color: var(--success);
    }
    
    .negative {
      color: var(--danger);
    }
    
    @media (max-width: 768px) {
      .grid {
        grid-template-columns: 1fr;
      }
      
      header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }
      
      .toolbar {
        width: 100%;
      }
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
</head>
<body>
  <div class="container">
    <header>
      <div class="header-left">
        <h1>Procurement Dashboard</h1>
        <div class="muted">Periode default: 6 bulan terakhir. Sesuaikan tanggal untuk filter.</div>
      </div>
      <div class="toolbar">
        <label>
          Dari:
          <input type="date" id="from" value="2023-07-01">
        </label>
        <label>
          Sampai:
          <input type="date" id="to" value="2023-12-31">
        </label>
        <button id="apply">Terapkan Filter</button>
      </div>
    </header>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Total Requests</div>
        <div class="stat-value">1,247</div>
        <div class="stat-change positive">+12% dari periode sebelumnya</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Total Nilai Procurement</div>
        <div class="stat-value">Rp 4.8M</div>
        <div class="stat-change positive">+8% dari periode sebelumnya</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Avg Lead Time</div>
        <div class="stat-value">5.2 hari</div>
        <div class="stat-change negative">+0.3 hari dari periode sebelumnya</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Fulfillment Rate</div>
        <div class="stat-value">94.5%</div>
        <div class="stat-change positive">+2.1% dari periode sebelumnya</div>
      </div>
    </div>

    <div class="grid">
      <div class="card">
        <div class="card-header">
          <h3>Requests per Division per Month</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartDivision"></canvas>
        </div>
        <div id="tableDivision"></div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>Top Categories (by Total Qty)</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartCategory"></canvas>
        </div>
        <div id="tableCategory"></div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>Status PR (Ringkasan)</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartStatus"></canvas>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>Lead Time (hari)</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartLeadtime"></canvas>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>Belanja per Vendor (Top 5)</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartVendor"></canvas>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>Fulfilment Rate (Availability Check)</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartFulfillment"></canvas>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>Kepatuhan SLA Approval</h3>
          <div class="card-actions">
            <button>Lihat Detail</button>
          </div>
        </div>
        <div class="chart-container">
          <canvas id="chartSLA"></canvas>
        </div>
      </div>
    </div>
  </div>

<script>
const fmtID = new Intl.NumberFormat('id-ID');

const fromEl = document.getElementById('from');
const toEl   = document.getElementById('to');
const btn    = document.getElementById('apply');

let chartDivision, chartCategory, chartStatus, chartLeadtime, chartVendor, chartFulfillment, chartSLA;

// Data dummy untuk semua chart
const dummyData = {
  division: {
    labels: ['2023-07', '2023-08', '2023-09', '2023-10', '2023-11', '2023-12'],
    datasets: [
      { label: 'IT', data: [12, 19, 15, 22, 18, 25] },
      { label: 'Finance', data: [8, 12, 10, 15, 14, 18] },
      { label: 'HR', data: [5, 8, 6, 10, 9, 12] },
      { label: 'Operations', data: [15, 22, 18, 25, 20, 28] }
    ]
  },
  categories: {
    aggregate: {
      'Elektronik': 245,
      'ATK': 189,
      'Furniture': 156,
      'Kendaraan': 132,
      'Software': 98,
      'Perlengkapan Kantor': 87,
      'Makanan & Minuman': 76,
      'Lainnya': 264
    }
  },
  status: {
    labels: ['Approved', 'Pending', 'Rejected', 'Draft'],
    data: [65, 20, 8, 7]
  },
  leadtime: {
    labels: ['2023-07', '2023-08', '2023-09', '2023-10', '2023-11', '2023-12'],
    datasets: [
      { label: 'Rata-rata Lead Time', data: [4.8, 5.2, 5.5, 4.9, 5.3, 5.1] },
      { label: 'Target Lead Time', data: [5, 5, 5, 5, 5, 5] }
    ]
  },
  vendorSpend: {
    labels: ['2023-07', '2023-08', '2023-09', '2023-10', '2023-11', '2023-12'],
    datasets: [
      { label: 'PT. ABC Supplier', data: [12000000, 15000000, 18000000, 14000000, 16000000, 19000000] },
      { label: 'CV. Jaya Mandiri', data: [8000000, 9500000, 11000000, 10000000, 12000000, 14000000] },
      { label: 'PT. Global Elektronik', data: [6000000, 7500000, 9000000, 8500000, 9500000, 11000000] },
      { label: 'Toko Sinar Baru', data: [5000000, 6500000, 7000000, 6000000, 7500000, 8000000] },
      { label: 'PT. Mitra Sejahtera', data: [4000000, 5500000, 6000000, 5000000, 6500000, 7000000] }
    ]
  },
  fulfillment: {
    labels: ['2023-07', '2023-08', '2023-09', '2023-10', '2023-11', '2023-12'],
    datasets: [
      { label: 'Tersedia', data: [85, 88, 90, 92, 94, 95] },
      { label: 'Backorder', data: [10, 8, 6, 5, 4, 3] },
      { label: 'Tidak Tersedia', data: [5, 4, 4, 3, 2, 2] }
    ]
  },
  sla: {
    labels: ['2023-07', '2023-08', '2023-09', '2023-10', '2023-11', '2023-12'],
    datasets: [
      { label: 'Kepatuhan SLA', data: [78, 82, 85, 88, 90, 92] },
      { label: 'Target SLA', data: [85, 85, 85, 85, 85, 85] }
    ]
  }
};

function monthLabel(m) {
  const [y,mo] = m.split('-').map(Number);
  const d = new Date(y, mo-1, 1);
  return d.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
}

function color(idx) {
  const palette = [
    'rgba(59, 130, 246, 0.7)',
    'rgba(16, 185, 129, 0.7)',
    'rgba(245, 158, 11, 0.7)',
    'rgba(239, 68, 68, 0.7)',
    'rgba(139, 92, 246, 0.7)',
    'rgba(14, 165, 233, 0.7)',
    'rgba(20, 184, 166, 0.7)',
    'rgba(245, 158, 11, 0.7)',
  ];
  return palette[idx % palette.length];
}

function colorSolid(idx) {
  const c = color(idx).replace('0.7','1');
  return c;
}

function formatCurrency(value) {
  if (value >= 1000000) {
    return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
  } else if (value >= 1000) {
    return 'Rp ' + (value / 1000).toFixed(0) + 'K';
  }
  return 'Rp ' + value;
}

async function loadDivision() {
  const data = dummyData.division;

  // Render chart
  const labels = data.labels.map(monthLabel);
  const datasets = data.datasets.map((ds, i) => ({
    label: ds.label,
    data: ds.data,
    backgroundColor: color(i),
    borderWidth: 0,
    borderRadius: 4
  }));

  if (chartDivision) chartDivision.destroy();
  chartDivision = new Chart(document.getElementById('chartDivision'), {
    type: 'bar',
    data: { labels, datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { 
        x: { 
          stacked: true,
          grid: { display: false }
        }, 
        y: { 
          beginAtZero: true, 
          stacked: true, 
          ticks: { precision:0 },
          grid: { color: 'rgba(0,0,0,0.05)' }
        } 
      },
      plugins: { 
        legend: { 
          position: 'bottom',
          labels: { usePointStyle: true, padding: 20 }
        } 
      }
    }
  });

  // Table (top rank per month)
  const tableDiv = document.getElementById('tableDivision');
  let html = '<table><thead><tr><th>Bulan</th><th>Divisi</th><th>Requests</th></tr></thead><tbody>';
  data.labels.forEach((m, idx) => {
    // cari divisi dengan nilai tertinggi di bulan m
    let maxVal = -1, maxDiv = '-';
    data.datasets.forEach(ds => {
      const v = ds.data[idx] ?? 0;
      if (v > maxVal) { maxVal = v; maxDiv = ds.label; }
    });
    html += `<tr><td>${monthLabel(m)}</td><td>${maxDiv}</td><td>${fmtID.format(maxVal)}</td></tr>`;
  });
  html += '</tbody></table>';
  tableDiv.innerHTML = html;
}

async function loadCategories() {
  const data = dummyData.categories;

  const entries = Object.entries(data.aggregate).slice(0, 6);
  const labels = entries.map(([name]) => name);
  const values = entries.map(([_, val]) => val);

  if (chartCategory) chartCategory.destroy();
  chartCategory = new Chart(document.getElementById('chartCategory'), {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Total Qty',
        data: values,
        backgroundColor: labels.map((_, i) => color(i)),
        borderWidth: 0,
        borderRadius: 4
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      scales: { 
        x: { 
          beginAtZero: true,
          grid: { color: 'rgba(0,0,0,0.05)' }
        },
        y: {
          grid: { display: false }
        }
      },
      plugins: { legend: { display: false } }
    }
  });

  // Table
  const table = document.getElementById('tableCategory');
  let html = '<table><thead><tr><th>Kategori</th><th>Total Qty</th></tr></thead><tbody>';
  entries.forEach(([name, val]) => {
    html += `<tr><td>${name}</td><td>${fmtID.format(val)}</td></tr>`;
  });
  html += '</tbody></table>';
  table.innerHTML = html;
}

async function loadStatus() {
  const data = dummyData.status;
  if (chartStatus) chartStatus.destroy();
  chartStatus = new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
      labels: data.labels,
      datasets: [{ 
        data: data.data, 
        backgroundColor: data.labels.map((_,i)=>color(i)),
        borderWidth: 0
      }]
    },
    options: { 
      responsive: true,
      maintainAspectRatio: false,
      plugins: { 
        legend: { 
          position: 'bottom',
          labels: { usePointStyle: true, padding: 20 }
        } 
      },
      cutout: '65%'
    }
  });
}

async function loadLeadtime() {
  const data = dummyData.leadtime;
  if (chartLeadtime) chartLeadtime.destroy();
  chartLeadtime = new Chart(document.getElementById('chartLeadtime'), {
    type: 'line',
    data: {
      labels: data.labels.map(monthLabel),
      datasets: data.datasets.map((ds,i)=>({
        label: ds.label,
        data: ds.data,
        borderColor: colorSolid(i),
        backgroundColor: i === 1 ? 'transparent' : color(i).replace('0.7', '0.1'),
        borderWidth: i === 1 ? 2 : 3,
        pointRadius: i === 1 ? 0 : 4,
        pointBackgroundColor: colorSolid(i),
        fill: i === 1 ? false : true,
        tension: 0.4
      }))
    },
    options: { 
      responsive: true,
      maintainAspectRatio: false,
      plugins: { 
        legend: { 
          position: 'bottom',
          labels: { usePointStyle: true, padding: 20 }
        } 
      }, 
      scales: { 
        y: { 
          beginAtZero: true,
          grid: { color: 'rgba(0,0,0,0.05)' }
        },
        x: {
          grid: { display: false }
        }
      } 
    }
  });
}

async function loadVendorSpend() {
  const data = dummyData.vendorSpend;
  if (chartVendor) chartVendor.destroy();
  chartVendor = new Chart(document.getElementById('chartVendor'), {
    type: 'bar',
    data: {
      labels: data.labels.map(monthLabel),
      datasets: data.datasets.map((ds,i)=>({
        label: ds.label,
        data: ds.data,
        backgroundColor: color(i),
        borderWidth: 0,
        borderRadius: 4
      }))
    },
    options: { 
      responsive: true,
      maintainAspectRatio: false,
      plugins: { 
        legend: { 
          position: 'bottom',
          labels: { usePointStyle: true, padding: 20 }
        } 
      }, 
      scales: { 
        y: { 
          beginAtZero: true,
          grid: { color: 'rgba(0,0,0,0.05)' },
          ticks: {
            callback: function(value) {
              return formatCurrency(value);
            }
          }
        },
        x: {
          grid: { display: false }
        }
      } 
    }
  });
}

async function loadFulfillment() {
  const data = dummyData.fulfillment;
  if (chartFulfillment) chartFulfillment.destroy();
  chartFulfillment = new Chart(document.getElementById('chartFulfillment'), {
    type: 'bar',
    data: {
      labels: data.labels.map(monthLabel),
      datasets: data.datasets.map((ds,i)=>({
        label: ds.label,
        data: ds.data,
        backgroundColor: color(i),
        borderWidth: 0,
        borderRadius: 4
      }))
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { 
        legend: { 
          position: 'bottom',
          labels: { usePointStyle: true, padding: 20 }
        } 
      },
      scales: { 
        x: { 
          stacked: true,
          grid: { display: false }
        }, 
        y: { 
          stacked: true, 
          beginAtZero: true,
          max: 100,
          grid: { color: 'rgba(0,0,0,0.05)' },
          ticks: {
            callback: function(value) {
              return value + '%';
            }
          }
        } 
      }
    }
  });
}

async function loadSLA() {
  const data = dummyData.sla;
  if (chartSLA) chartSLA.destroy();
  chartSLA = new Chart(document.getElementById('chartSLA'), {
    type: 'line',
    data: {
      labels: data.labels.map(monthLabel),
      datasets: data.datasets.map((ds,i)=>({
        label: ds.label,
        data: ds.data,
        borderColor: colorSolid(i),
        backgroundColor: i === 1 ? 'transparent' : color(i).replace('0.7', '0.1'),
        borderWidth: i === 1 ? 2 : 3,
        pointRadius: i === 1 ? 0 : 4,
        pointBackgroundColor: colorSolid(i),
        fill: i === 1 ? false : true,
        tension: 0.4
      }))
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { 
        legend: { 
          position: 'bottom',
          labels: { usePointStyle: true, padding: 20 }
        } 
      },
      scales: { 
        y: { 
          beginAtZero: true, 
          max: 100, 
          grid: { color: 'rgba(0,0,0,0.05)' },
          ticks: { 
            callback: v => v + '%' 
          } 
        },
        x: {
          grid: { display: false }
        }
      }
    }
  });
}

async function refreshAll() {
  await loadDivision();
  await loadCategories();
  await loadStatus();
  await loadLeadtime();
  await loadVendorSpend();
  await loadFulfillment();
  await loadSLA();
}

btn.addEventListener('click', refreshAll);

// initial load
refreshAll();
</script>
</body>
</html>