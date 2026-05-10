# WebSocket 环境搭建和使用说明

## 第一步：安装依赖

在 `backend` 目录下执行：

```bash
composer install
```

或者如果已经安装过，执行：

```bash
composer update
```

这将安装以下依赖：
- `workerman/gateway-worker` - WebSocket 服务端
- `workerman/gatewayclient` - GatewayClient 客户端库（用于命令中发送消息）

## 第二步：启动 WebSocket 服务

在 `backend` 目录下执行：

```bash
php start_win.php
```

服务将启动以下组件：
- **Register** 服务：监听 `127.0.0.1:1236`（注册中心）
- **Gateway** 服务：监听 `0.0.0.0:8282`（WebSocket 网关）
- **BusinessWorker** 服务：处理业务逻辑

启动成功后，你会看到类似以下输出：
```
Register start on text://0.0.0.0:1236
Gateway start on WebSocket://0.0.0.0:8282
BusinessWorker start
```

## 第三步：启动模拟数据生成器

**注意**：需要在**新的命令行窗口**中执行（保持 WebSocket 服务运行）

在 `backend` 目录下执行：

```bash
php think mock:sensor
```

这将开始生成模拟数据并推送到所有连接的 WebSocket 客户端。

## 第四步：前端连接测试

1. 在 HBuilderX 中打开 `frontend` 项目
2. 运行到浏览器或模拟器
3. 访问 `pages/index/index.vue` 页面
4. 页面会自动连接到 `ws://127.0.0.1:8282`
5. 打开浏览器控制台（F12），查看接收到的数据

## 数据格式

WebSocket 推送的数据格式：

```json
{
  "type": "sensor_data",
  "timestamp": 1234567890,
  "heartRate": 75,
  "emg": [-12.5, 23.4, -45.6, 67.8, -89.0, 12.3, -34.5, 56.7, -78.9, 90.1]
}
```

## 配置说明

### Redis 配置（可选）

如果已安装 Redis，可以在 `backend/config/cache.php` 中配置 Redis 连接信息。

模拟数据生成器会将最新数据写入 Redis（Key: `sensor:live`，过期时间 5 秒）。

### 端口配置

- WebSocket 端口：`8282`（可在 `start_win.php` 中修改）
- Register 端口：`1236`（可在 `start_win.php` 中修改）

## 故障排查

1. **WebSocket 连接失败**
   - 确保 `start_win.php` 正在运行
   - 检查防火墙是否阻止了 8282 端口
   - 检查前端 WebSocket URL 是否正确

2. **命令执行失败**
   - 确保已安装所有 Composer 依赖
   - 确保 WebSocket 服务正在运行（Register 服务必须在运行）

3. **Redis 连接失败**
   - Redis 配置是可选的，如果未配置 Redis，数据生成器会忽略 Redis 写入错误
   - 如需使用 Redis，请确保 Redis 服务正在运行

## 开发提示

- WebSocket 服务需要保持运行，不要关闭命令行窗口
- 数据生成器命令也需要保持运行
- 可以同时运行多个前端客户端进行测试
- 使用 `Ctrl+C` 停止服务或命令

