<div align="center">

# PRP - Real-time Physiological Data Visualization Platform (Rongtai Massage Chair)

**传感器数据实时可视化平台（荣泰按摩椅）**

![UI Preview](png/UI.png)

<br/>

![PHP](https://img.shields.io/badge/PHP-%3E%3D8.0-777BB4?style=for-the-badge&logo=php&logoColor=white)
![ThinkPHP](https://img.shields.io/badge/ThinkPHP-8.0-FF6B00?style=for-the-badge)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white)
![WebSocket](https://img.shields.io/badge/WebSocket-Real--Time-010101?style=for-the-badge)
![UniApp](https://img.shields.io/badge/UniApp-Cross--Platform-2B9939?style=for-the-badge)
![License](https://img.shields.io/badge/License-Apache--2.0-blue?style=for-the-badge)

<br/>

[中文](README.md) | English

</div>

---

## Introduction

PRP is a **hardware-software integrated** real-time physiological data visualization platform. It leverages WebSocket for real-time sensor data acquisition, pushing, and visualization. The system supports real-time monitoring of Heart Rate and EMG (Electromyography) data.

This is a student PRP project in collaboration with **Rongtai Massage Chair**. The original goal is to evaluate comfort through multimodal data collection and analysis, providing theoretical support for massage program design.

### Key Features

- **Real-time Data Push** — Millisecond-level data transmission via WebSocket at 10Hz
- **Multi-dimensional Visualization** — Heart rate curves, EMG waveforms, body heatmaps
- **User Management** — Full CRUD operations for user accounts
- **Historical Reports** — Data retrospective and trend analysis
- **Cross-platform** — Built with UniApp, supports H5, Mini Programs, and Native Apps

---

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                      Frontend (UniApp)                       │
│         Vue 3 + WebSocket Client + ECharts/uCharts           │
│                                                             │
│   ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐  │
│   │ Realtime  │  │ Analysis │  │ History  │  │ User Mgmt│  │
│   │ Monitor   │  │          │  │ Reports  │  │          │  │
│   └──────────┘  └──────────┘  └──────────┘  └──────────┘  │
└──────────────────────────┬──────────────────────────────────┘
                           │ WebSocket (ws://host:8282)
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                GatewayWorker Cluster                         │
│   ┌────────────┐  ┌────────────┐  ┌─────────────────────┐  │
│   │  Register   │  │  Gateway   │  │  BusinessWorker     │  │
│   │  :1236      │  │  :8282     │  │  (Business Logic)   │  │
│   └────────────┘  └────────────┘  └─────────────────────┘  │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                  ThinkPHP 8 Application                     │
│   ┌─────────────────────────────────────────────────────┐   │
│   │  MockSensorData Command (Data Generator / Sensor)    │   │
│   │  → Heart Rate (60-120 bpm)  → EMG (10-ch floats)    │   │
│   └─────────────────────────────────────────────────────┘   │
└──────────────────────────┬──────────────────────────────────┘
                           │
              ┌────────────┴────────────┐
              │      Redis (Optional)    │
              │   Live Data Cache / TTL  │
              └─────────────────────────┘
```

---

## Feature Modules

| Module | Page | Description |
|:---:|:---:|:---|
| **Login** | `log_in.vue` | User authentication |
| **Real-time Monitor** | `mainhomepage.vue` | Heart rate curve & EMG waveform live display |
| **Data Analysis** | `analysepage.vue` | Data trend analysis & visualization |
| **History Reports** | `historicalreport.vue` | Historical data review & report export |
| **User Management** | `uermanage.vue` | User list, add, edit, delete |

---

## Tech Stack

<table>
<tr>
<td valign="top" width="50%">

**Backend**

| Tech | Version | Purpose |
|:---|:---:|:---|
| PHP | >= 8.0 | Runtime |
| ThinkPHP | 8.0 | Web Framework |
| GatewayWorker | 3.0 | WebSocket Service |
| Workerman | 4.2 | Async Event-driven |
| Redis | - | Data Cache (Optional) |

</td>
<td valign="top" width="50%">

**Frontend**

| Tech | Version | Purpose |
|:---|:---:|:---|
| Vue.js | 3.x | UI Framework |
| UniApp | - | Cross-platform |
| uCharts | - | Data Charts |
| SCSS | - | Style Preprocessor |

</td>
</tr>
</table>

---

## Quick Start

### Prerequisites

- **PHP** >= 8.0
- **Composer** >= 2.0
- **Node.js** >= 16 (Frontend development)
- **HBuilderX** (Recommended, UniApp IDE)

### Backend

```bash
cd backend
composer install

# Windows: one-click start WebSocket services
start_all_win.bat

# Start mock data generator (new terminal)
php think mock:sensor
```

### Frontend

```bash
cd frontend

# Option 1: Open with HBuilderX
# Run → Run to Browser → Chrome

# Option 2: CLI
npm install
npm run dev:h5
```

### Production (Linux)

```bash
cd backend
composer install --no-dev

# Use Supervisor for process management
sudo supervisorctl start register
sudo supervisorctl start gateway
sudo supervisorctl start businessworker
```

> See [DEPLOYMENT.md](backend/DEPLOYMENT.md) for details.

---

## Project Structure

```
prp-project/
├── backend/                    # Backend Services
│   ├── app/
│   │   ├── command/
│   │   │   └── MockSensorData.php    # Data Generator
│   │   ├── gateway/
│   │   │   └── Events.php            # WebSocket Event Handler
│   │   └── controller/
│   │       └── Index.php             # Controller
│   ├── config/                 # Config Files
│   ├── start_all_win.bat       # Windows One-click Start
│   ├── start_register*.php     # Register Service
│   ├── start_gateway*.php      # Gateway Service
│   └── start_businessworker*.php
│
├── frontend/                   # Frontend App
│   ├── pages/
│   │   ├── index/              # Login Page
│   │   ├── mainpage/           # Real-time Monitor
│   │   ├── analysepage/        # Data Analysis
│   │   ├── historicalreport/   # History Reports
│   │   └── uermanage/          # User Management
│   ├── component/              # Shared Components
│   │   ├── chart/              # Chart Components
│   │   ├── heatmap/            # Heatmap Component
│   │   ├── sidebar/            # Sidebar
│   │   └── top-header/         # Top Navigation
│   └── static/                 # Static Assets
│
└── png/                        # Screenshots
```

---

## Data Format

WebSocket pushed data format:

```json
{
  "type": "sensor_data",
  "timestamp": 1701234567,
  "heartRate": 75,
  "emg": [-12.5, 23.4, -45.6, 67.8, -89.0, 12.3, -34.5, 56.7, -78.9, 90.1]
}
```

| Field | Type | Description |
|:---|:---:|:---|
| `type` | string | Data type identifier |
| `timestamp` | int | Unix timestamp |
| `heartRate` | int | Heart rate value (bpm) |
| `emg` | float[] | EMG signal array (10 samples) |

---

## Documentation

- [System Architecture](backend/ARCHITECTURE.md)
- [Deployment Guide](backend/DEPLOYMENT.md)
- [WebSocket Setup](backend/WEBSOCKET_SETUP.md)

---

## Contributing

1. Fork this repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## License

This project is licensed under the Apache-2.0 License - see the [LICENSE](backend/LICENSE.txt) file for details.

---

<div align="center">

**Made with passion for real-time data visualization**

</div>
