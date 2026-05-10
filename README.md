<div align="center">

# PRP - 传感器数据实时可视化平台（荣泰按摩椅）

**A Real-time Physiological Data Visualization Platform**

![UI Preview](png/UI.png)

<br/>

![PHP](https://img.shields.io/badge/PHP-%3E%3D8.0-777BB4?style=for-the-badge&logo=php&logoColor=white)
![ThinkPHP](https://img.shields.io/badge/ThinkPHP-8.0-FF6B00?style=for-the-badge)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white)
![WebSocket](https://img.shields.io/badge/WebSocket-Real--Time-010101?style=for-the-badge)
![UniApp](https://img.shields.io/badge/UniApp-Cross--Platform-2B9939?style=for-the-badge)
![License](https://img.shields.io/badge/License-Apache--2.0-blue?style=for-the-badge)

<br/>

[English](#introduction) | [中文](#项目简介)

</div>

---

## 项目简介

是一个**软硬件结合**的生理数据（肌电和心率）实时可视化平台，通过 WebSocket 实现传感器数据的实时采集、推送与可视化展示。系统支持心率（Heart Rate）和肌电（EMG）数据的实时监控，项目属于学生prp项目，为学校和荣泰按摩椅合作项目，项目最初立意是通过多模态的数据采集与分析进行舒适度的评估，为按摩椅的按摩程序设计作为理论支撑。

### 核心亮点

- **实时数据推送** — 基于 WebSocket 的毫秒级数据传输，10次/秒推送频率
- **多维数据可视化** — 心率曲线、肌电波形、热力图等多种图表展示
- **用户管理系统** — 完整的用户增删改查功能
- **历史报告分析** — 历史数据回溯与趋势分析
- **跨平台支持** — 基于 UniApp，支持 H5、小程序、App 多端运行
---

## 系统架构

```
┌─────────────────────────────────────────────────────────────┐
│                      前端 (UniApp)                          │
│         Vue 3 + WebSocket Client + ECharts/uCharts          │
│                                                             │
│   ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐  │
│   │ 实时监控  │  │ 数据分析  │  │ 历史报告  │  │ 用户管理  │  │
│   └──────────┘  └──────────┘  └──────────┘  └──────────┘  │
└──────────────────────────┬──────────────────────────────────┘
                           │ WebSocket (ws://host:8282)
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                GatewayWorker 服务集群                         │
│   ┌────────────┐  ┌────────────┐  ┌─────────────────────┐  │
│   │  Register   │  │  Gateway   │  │  BusinessWorker     │  │
│   │  :1236      │  │  :8282     │  │  (业务逻辑处理)      │  │
│   └────────────┘  └────────────┘  └─────────────────────┘  │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                  ThinkPHP 8 应用层                           │
│   ┌─────────────────────────────────────────────────────┐   │
│   │  MockSensorData Command (数据生成 / 传感器接入)       │   │
│   │  → 心率数据 (60-120 bpm)  → 肌电数据 (10通道浮点)    │   │
│   └─────────────────────────────────────────────────────┘   │
└──────────────────────────┬──────────────────────────────────┘
                           │
              ┌────────────┴────────────┐
              │      Redis (可选)        │
              │   实时数据缓存 / TTL     │
              └─────────────────────────┘
```

---

## 功能模块

| 模块 | 页面 | 说明 |
|:---:|:---:|:---|
| **登录** | `log_in.vue` | 用户身份认证 |
| **实时监控** | `mainhomepage.vue` | 心率曲线、肌电波形实时展示 |
| **数据分析** | `analysepage.vue` | 数据趋势分析与可视化 |
| **历史报告** | `historicalreport.vue` | 历史数据回溯与报告导出 |
| **用户管理** | `uermanage.vue` | 用户列表、新增、编辑、删除 |

---

## 技术栈

<table>
<tr>
<td valign="top" width="50%">

**后端 Backend**

| 技术 | 版本 | 用途 |
|:---|:---:|:---|
| PHP | >= 8.0 | 运行环境 |
| ThinkPHP | 8.0 | Web 框架 |
| GatewayWorker | 3.0 | WebSocket 服务 |
| Workerman | 4.2 | 异步事件驱动 |
| Redis | - | 数据缓存（可选） |

</td>
<td valign="top" width="50%">

**前端 Frontend**

| 技术 | 版本 | 用途 |
|:---|:---:|:---|
| Vue.js | 3.x | UI 框架 |
| UniApp | - | 跨平台方案 |
| uCharts | - | 数据图表 |
| SCSS | - | 样式预处理 |

</td>
</tr>
</table>

---

## 快速开始

### 环境要求

- **PHP** >= 8.0
- **Composer** >= 2.0
- **Node.js** >= 16（前端开发）
- **HBuilderX**（推荐，UniApp 开发工具）

### 后端启动

```bash
# 进入后端目录
cd backend

# 安装依赖
composer install

# Windows 一键启动 WebSocket 服务
start_all_win.bat

# 启动模拟数据生成器（新开命令行窗口）
php think mock:sensor
```

### 前端启动

```bash
# 进入前端目录
cd frontend

# 使用 HBuilderX 打开项目
# 运行 → 运行到浏览器 → Chrome

# 或使用 CLI
npm install
npm run dev:h5
```

### 生产部署（Linux）

```bash
# 后端
cd backend
composer install --no-dev

# 使用 Supervisor 管理进程
sudo supervisorctl start register
sudo supervisorctl start gateway
sudo supervisorctl start businessworker
```

> 详细部署文档请参考 [DEPLOYMENT.md](backend/DEPLOYMENT.md)

---

## 项目结构

```
prp-project/
├── backend/                    # 后端服务
│   ├── app/
│   │   ├── command/
│   │   │   └── MockSensorData.php    # 数据生成器
│   │   ├── gateway/
│   │   │   └── Events.php            # WebSocket 事件处理
│   │   └── controller/
│   │       └── Index.php             # 控制器
│   ├── config/                 # 配置文件
│   ├── start_all_win.bat       # Windows 一键启动
│   ├── start_register*.php     # Register 服务
│   ├── start_gateway*.php      # Gateway 服务
│   └── start_businessworker*.php
│
├── frontend/                   # 前端应用
│   ├── pages/
│   │   ├── index/              # 登录页
│   │   ├── mainpage/           # 实时监控主页
│   │   ├── analysepage/        # 数据分析页
│   │   ├── historicalreport/   # 历史报告页
│   │   └── uermanage/          # 用户管理页
│   ├── component/              # 公共组件
│   │   ├── chart/              # 图表组件
│   │   ├── heatmap/            # 热力图组件
│   │   ├── sidebar/            # 侧边栏
│   │   └── top-header/         # 顶部导航
│   └── static/                 # 静态资源
│
└── png/                        # 项目截图
```

---

## 数据格式

WebSocket 推送的数据格式：

```json
{
  "type": "sensor_data",
  "timestamp": 1701234567,
  "heartRate": 75,
  "emg": [-12.5, 23.4, -45.6, 67.8, -89.0, 12.3, -34.5, 56.7, -78.9, 90.1]
}
```

| 字段 | 类型 | 说明 |
|:---|:---:|:---|
| `type` | string | 数据类型标识 |
| `timestamp` | int | Unix 时间戳 |
| `heartRate` | int | 心率值 (bpm) |
| `emg` | float[] | 肌电信号数组（10 个采样点） |

---

## 相关文档

- [系统架构与技术路径](backend/ARCHITECTURE.md)
- [部署指南](backend/DEPLOYMENT.md)
- [WebSocket 配置说明](backend/WEBSOCKET_SETUP.md)

---

## Introduction

PRP is a **hardware-software integrated** real-time physiological data visualization platform. It leverages WebSocket for real-time sensor data acquisition, pushing, and visualization. The system supports real-time monitoring of Heart Rate and EMG (Electromyography) data, suitable for health monitoring and sports analysis scenarios.

### Key Features

- **Real-time Data Push** — Millisecond-level data transmission via WebSocket at 10Hz
- **Multi-dimensional Visualization** — Heart rate curves, EMG waveforms, body heatmaps
- **User Management** — Full CRUD operations for user accounts
- **Historical Reports** — Data retrospective and trend analysis
- **Cross-platform** — Built with UniApp, supports H5, Mini Programs, and Native Apps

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
