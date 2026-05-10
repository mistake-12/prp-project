# 后端从 0 部署文档

## 📋 目录

- [环境要求](#环境要求)
- [Windows 环境部署](#windows-环境部署)
- [Linux 环境部署](#linux-环境部署)
- [服务启动](#服务启动)
- [验证部署](#验证部署)
- [常见问题](#常见问题)
- [生产环境配置](#生产环境配置)

---

## 环境要求

### 必需环境

| 软件 | 版本要求 | 说明 |
|------|---------|------|
| **PHP** | >= 8.0.0 | 运行环境 |
| **Composer** | >= 2.0 | PHP 依赖管理工具 |
| **Redis** | >= 5.0 | 可选，用于数据缓存 |

### 推荐环境

- **Windows**：PhpStudy 2021+（集成 PHP、MySQL、Redis）
- **Linux**：Ubuntu 20.04+ / CentOS 7+

### PHP 扩展要求

- `php_sockets`：Socket 扩展（必需）
- `php_pcntl`：进程控制扩展（Linux 必需，Windows 不支持）
- `php_posix`：POSIX 扩展（Linux 必需，Windows 不支持）
- `php_redis`：Redis 扩展（可选）

---

## Windows 环境部署

### 步骤 1：安装 PHP 环境

#### 方式一：使用 PhpStudy（推荐）

1. **下载 PhpStudy**
   - 访问：https://www.xp.cn/
   - 下载最新版本并安装

2. **配置 PHP**
   - 打开 PhpStudy
   - 选择 PHP 版本 >= 8.0
   - 确保启用以下扩展：
     - `php_sockets`
     - `php_redis`（如果使用 Redis）

3. **验证 PHP 安装**
   ```bash
   php -v
   # 应该显示 PHP 8.0.x 或更高版本
   ```

#### 方式二：手动安装 PHP

1. **下载 PHP**
   - 访问：https://windows.php.net/download/
   - 下载 PHP 8.0+ Thread Safe 版本

2. **配置环境变量**
   - 将 PHP 目录添加到系统 PATH
   - 验证：`php -v`

### 步骤 2：安装 Composer

1. **下载 Composer**
   - 访问：https://getcomposer.org/download/
   - 下载 `Composer-Setup.exe` 并安装

2. **验证安装**
   ```bash
   composer --version
   ```

### 步骤 3：安装 Redis（可选）

1. **使用 PhpStudy**
   - PhpStudy 自带 Redis，直接启用即可

2. **手动安装**
   - 下载：https://github.com/microsoftarchive/redis/releases
   - 解压并运行 `redis-server.exe`

### 步骤 4：克隆/下载项目

```bash
# 进入项目目录
cd F:\桌面\prp12.7\backend
```

### 步骤 5：安装依赖

```bash
# 安装 Composer 依赖
composer install

# 如果 composer.lock 不存在或需要更新
composer update
```

**预期输出**：
```
Loading composer repositories with package information
Installing dependencies from lock file
Package operations: X installs, 0 updates, 0 removals
  - Installing workerman/workerman (v4.2.1)
  - Installing workerman/gateway-worker (v3.1.18)
  - Installing workerman/gatewayclient (v3.1.1)
  ...
Generating autoload files
```

### 步骤 6：配置项目

#### 6.1 检查配置文件

确认以下配置文件存在：
- `config/console.php`：命令配置
- `config/cache.php`：缓存配置（Redis）

#### 6.2 配置 Redis（可选）

编辑 `config/cache.php`：
```php
'redis' => [
    'type'       => 'redis',
    'host'       => '127.0.0.1',
    'port'       => 6379,
    'password'   => '',  // 如果有密码，填写密码
    'prefix'     => '',
    'expire'     => 0,
],
```

### 步骤 7：启动服务

#### 方式一：使用批处理文件（推荐）

```bash
# 双击运行或在命令行执行
start_all_win.bat
```

这会自动打开三个命令行窗口，分别运行：
- Register 服务
- Gateway 服务
- BusinessWorker 服务

#### 方式二：手动启动（三个命令行窗口）

**窗口 1 - Register 服务**：
```bash
php start_register_win.php
```

**窗口 2 - Gateway 服务**：
```bash
php start_gateway_win.php
```

**窗口 3 - BusinessWorker 服务**：
```bash
php start_businessworker_win.php
```

**窗口 4 - 数据生成器**（新开窗口）：
```bash
php think mock:sensor
```

### 步骤 8：验证部署

1. **检查服务状态**
   - Register：应显示 `Register start on text://0.0.0.0:1236 [ok]`
   - Gateway：应显示 `Gateway start on WebSocket://0.0.0.0:8282 [ok]`
   - BusinessWorker：应显示 `BusinessWorker start [ok]`

2. **测试 WebSocket 连接**
   - 使用浏览器控制台或 WebSocket 测试工具
   - 连接地址：`ws://127.0.0.1:8282`

3. **检查数据生成**
   - 数据生成器应显示：`Sent X data packets...`

---

## Linux 环境部署

### 步骤 1：安装 PHP 8.0+

#### Ubuntu/Debian

```bash
# 添加 PHP 仓库
sudo apt update
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update

# 安装 PHP 8.0 及扩展
sudo apt install -y php8.0 php8.0-cli php8.0-fpm php8.0-mbstring \
    php8.0-xml php8.0-curl php8.0-zip php8.0-redis

# 验证安装
php -v
```

#### CentOS/RHEL

```bash
# 安装 EPEL 仓库
sudo yum install -y epel-release

# 安装 Remi 仓库
sudo yum install -y https://rpms.remirepo.net/enterprise/remi-release-7.rpm

# 启用 PHP 8.0 仓库
sudo yum-config-manager --enable remi-php80

# 安装 PHP 8.0 及扩展
sudo yum install -y php php-cli php-fpm php-mbstring \
    php-xml php-curl php-zip php-redis

# 验证安装
php -v
```

### 步骤 2：安装 Composer

```bash
# 下载 Composer
curl -sS https://getcomposer.org/installer | php

# 移动到全局目录
sudo mv composer.phar /usr/local/bin/composer

# 验证安装
composer --version
```

### 步骤 3：安装 Redis（可选）

#### Ubuntu/Debian

```bash
sudo apt install -y redis-server
sudo systemctl start redis
sudo systemctl enable redis
```

#### CentOS/RHEL

```bash
sudo yum install -y redis
sudo systemctl start redis
sudo systemctl enable redis
```

### 步骤 4：部署项目

```bash
# 克隆或上传项目到服务器
cd /var/www/backend  # 或你的项目目录

# 安装依赖
composer install --no-dev --optimize-autoloader
```

### 步骤 5：配置 Supervisor（进程守护）

#### 5.1 安装 Supervisor

```bash
# Ubuntu/Debian
sudo apt install -y supervisor

# CentOS/RHEL
sudo yum install -y supervisor
```

#### 5.2 创建配置文件

创建 `/etc/supervisor/conf.d/gateway-worker.conf`：

```ini
[program:register]
command=php /var/www/backend/start_register.php
directory=/var/www/backend
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/backend/runtime/logs/register.log

[program:gateway]
command=php /var/www/backend/start_gateway.php
directory=/var/www/backend
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/backend/runtime/logs/gateway.log

[program:businessworker]
command=php /var/www/backend/start_businessworker.php
directory=/var/www/backend
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/backend/runtime/logs/businessworker.log

[program:mocksensor]
command=php /var/www/backend/think mock:sensor
directory=/var/www/backend
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/backend/runtime/logs/mocksensor.log
```

#### 5.3 启动 Supervisor

```bash
# 重新加载配置
sudo supervisorctl reread
sudo supervisorctl update

# 启动所有服务
sudo supervisorctl start all

# 查看状态
sudo supervisorctl status
```

### 步骤 6：配置防火墙

```bash
# Ubuntu/Debian (UFW)
sudo ufw allow 8282/tcp
sudo ufw allow 1236/tcp

# CentOS/RHEL (firewalld)
sudo firewall-cmd --permanent --add-port=8282/tcp
sudo firewall-cmd --permanent --add-port=1236/tcp
sudo firewall-cmd --reload
```

---

## 服务启动

### Windows 环境

#### 快速启动（推荐）

```bash
# 双击运行
start_all_win.bat
```

#### 手动启动

需要**四个命令行窗口**：

1. **Register 服务**
   ```bash
   cd F:\桌面\prp12.7\backend
   php start_register_win.php
   ```

2. **Gateway 服务**
   ```bash
   cd F:\桌面\prp12.7\backend
   php start_gateway_win.php
   ```

3. **BusinessWorker 服务**
   ```bash
   cd F:\桌面\prp12.7\backend
   php start_businessworker_win.php
   ```

4. **数据生成器**
   ```bash
   cd F:\桌面\prp12.7\backend
   php think mock:sensor
   ```

### Linux 环境

```bash
# 使用 Supervisor 管理（推荐）
sudo supervisorctl start all

# 或手动启动（不推荐生产环境）
php start_register.php &
php start_gateway.php &
php start_businessworker.php &
php think mock:sensor &
```

---

## 验证部署

### 1. 检查服务端口

```bash
# Windows
netstat -ano | findstr "8282"
netstat -ano | findstr "1236"

# Linux
netstat -tlnp | grep 8282
netstat -tlnp | grep 1236
```

### 2. 测试 WebSocket 连接

**使用浏览器控制台**：
```javascript
const ws = new WebSocket('ws://127.0.0.1:8282');
ws.onopen = () => console.log('连接成功');
ws.onmessage = (e) => console.log('收到数据:', e.data);
```

**使用 curl（Linux）**：
```bash
curl -i -N -H "Connection: Upgrade" \
     -H "Upgrade: websocket" \
     -H "Sec-WebSocket-Key: test" \
     -H "Sec-WebSocket-Version: 13" \
     http://127.0.0.1:8282/
```

### 3. 检查日志

**Windows**：查看命令行输出

**Linux**：
```bash
# Supervisor 日志
sudo supervisorctl tail -f register
sudo supervisorctl tail -f gateway
sudo supervisorctl tail -f businessworker
sudo supervisorctl tail -f mocksensor

# 或查看日志文件
tail -f /var/www/backend/runtime/logs/*.log
```

---

## 常见问题

### Q1: Windows 下提示 "multi workers init in one php file are not support"

**原因**：Windows 环境下 Workerman 不支持在同一个文件中启动多个 Worker。

**解决**：使用分离的启动文件：
- `start_register_win.php`
- `start_gateway_win.php`
- `start_businessworker_win.php`

### Q2: 连接失败 "Could not connect to register"

**原因**：Register 服务未启动或端口被占用。

**解决**：
1. 确保 Register 服务正在运行
2. 检查端口 1236 是否被占用
3. 检查防火墙设置

### Q3: GatewayClient 无法连接

**原因**：Register 服务未启动。

**解决**：必须先启动 Register 服务，再启动数据生成器。

### Q4: Composer 安装失败

**原因**：网络问题或依赖冲突。

**解决**：
```bash
# 使用国内镜像
composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/

# 清除缓存
composer clear-cache

# 重新安装
composer install
```

### Q5: Redis 连接失败

**原因**：Redis 未启动或配置错误。

**解决**：
1. 检查 Redis 服务是否运行
2. 检查 `config/cache.php` 中的 Redis 配置
3. 注意：Redis 是可选的，不影响核心功能

### Q6: Linux 下服务无法启动

**原因**：缺少 PHP 扩展或权限问题。

**解决**：
```bash
# 检查 PHP 扩展
php -m | grep sockets
php -m | grep pcntl
php -m | grep posix

# 检查文件权限
chmod +x start_*.php
chmod +x think
```

---

## 生产环境配置

### 1. 性能优化

#### 多进程配置

编辑启动文件，增加进程数：

```php
// start_gateway.php
$gateway->count = 4;  // 4个进程

// start_businessworker.php
$worker->count = 4;   // 4个进程
```

#### 日志管理

```bash
# 配置日志轮转
sudo vim /etc/logrotate.d/gateway-worker

# 内容：
/var/www/backend/runtime/logs/*.log {
    daily
    rotate 7
    compress
    missingok
    notifempty
}
```

### 2. 安全配置

#### 防火墙规则

```bash
# 只允许特定 IP 访问
sudo ufw allow from 192.168.1.0/24 to any port 8282
```

#### SSL/TLS 支持

编辑 `start_gateway.php`：
```php
$gateway = new Gateway("wss://0.0.0.0:8282");
$gateway->transport = 'ssl';
$gateway->sslCert = '/path/to/cert.pem';
$gateway->sslKey = '/path/to/key.pem';
```

### 3. 监控告警

#### 使用 Supervisor 监控

```bash
# 查看所有服务状态
sudo supervisorctl status

# 重启服务
sudo supervisorctl restart all
```

#### 自定义监控脚本

创建 `monitor.sh`：
```bash
#!/bin/bash
if ! pgrep -f "start_register.php" > /dev/null; then
    echo "Register 服务未运行，正在重启..."
    sudo supervisorctl restart register
fi
# 类似检查其他服务...
```

添加到 crontab：
```bash
*/5 * * * * /path/to/monitor.sh
```

### 4. 备份策略

```bash
# 备份配置文件
tar -czf backup-$(date +%Y%m%d).tar.gz \
    config/ \
    app/ \
    composer.json
```

---

## 相关文档

- [系统架构文档](./ARCHITECTURE.md)
- [WebSocket 设置文档](./WEBSOCKET_SETUP.md)
- [ThinkPHP 8 官方文档](https://doc.thinkphp.cn)

---

## 技术支持

如遇到问题，请检查：
1. PHP 版本是否符合要求
2. 所有必需扩展是否已安装
3. 端口是否被占用
4. 防火墙设置是否正确
5. 日志文件中的错误信息

---

**最后更新**：2025-12-07

