查看当前项目结构，了解数据格式和现有实现：


[3 tools called]


基于当前项目结构，以下是接入真实传感器数据的方案：

## 真实传感器数据接入方案

### 一、硬件接口方案

#### 1. 常见传感器接口类型

| 接口类型 | 适用场景 | 优点 | 缺点 |
|---------|---------|------|------|
| **串口 (UART/RS232)** | 有线连接，稳定可靠 | 简单、稳定、延迟低 | 需要串口驱动 |
| **USB (HID/CDC)** | 即插即用 | 无需驱动（HID）、高速 | 需要USB线 |
| **蓝牙 (BLE/Classic)** | 无线连接 | 便携、无束缚 | 可能不稳定 |
| **WiFi (TCP/UDP)** | 网络传输 | 远程、多设备 | 延迟较高 |
| **SPI/I2C** | 嵌入式板卡 | 高速、多设备 | 需要开发板 |

#### 2. 推荐方案

- 开发阶段：串口或 USB（稳定、易调试）
- 生产环境：蓝牙 BLE（便携、用户体验好）

---

### 二、数据接收层设计

#### 方案 A：串口/USB 接收（推荐用于开发）

需要创建新的 Command 来接收串口数据：

```php
// app/command/SerialSensorReader.php
<?php
namespace app\command;

use think\console\Command;
use GatewayClient\Gateway;

class SerialSensorReader extends Command
{
    protected function configure()
    {
        $this->setName('sensor:read')
            ->setDescription('Read real sensor data from serial port');
    }

    protected function execute(Input $input, Output $output)
    {
        Gateway::$registerAddress = '127.0.0.1:1236';
        
        // 方案1：使用 PHP 串口库（需要安装扩展）
        // 需要安装：composer require php-serial/php-serial
        
        // 方案2：使用 Python 脚本 + PHP 调用（推荐）
        // Python 脚本读取串口，通过标准输出或文件传递给 PHP
        
        // 方案3：使用 Node.js 中间件
        // Node.js 读取串口，通过 HTTP API 或 WebSocket 传递给 PHP
    }
}
```

#### 方案 B：Python 中间件（推荐）

创建 Python 脚本作为数据采集层：

```python
# sensor_reader.py
import serial
import json
import sys
import time

# 配置串口
ser = serial.Serial(
    port='COM3',        # Windows: COM3, Linux: /dev/ttyUSB0
    baudrate=115200,
    timeout=1
)

while True:
    try:
        # 读取串口数据（根据传感器协议解析）
        raw_data = ser.readline().decode('utf-8').strip()
        
        if raw_data:
            # 解析数据（示例格式：HR:75,EMG:12.5,-3.2,...）
            data = parse_sensor_data(raw_data)
            
            # 输出 JSON 格式（PHP 通过管道读取）
            print(json.dumps(data))
            sys.stdout.flush()
            
    except Exception as e:
        print(f"Error: {e}", file=sys.stderr)
        time.sleep(0.1)
```

PHP 调用 Python：

```php
// 在 Command 中
$process = popen('python sensor_reader.py', 'r');
while (!feof($process)) {
    $line = fgets($process);
    $data = json_decode($line, true);
    if ($data) {
        // 处理并推送数据
        $this->processAndPush($data);
    }
}
```

#### 方案 C：HTTP API 接收（适合 WiFi 传感器）

创建 API 接口接收传感器数据：

```php
// app/controller/Sensor.php
<?php
namespace app\controller;

use app\BaseController;
use GatewayClient\Gateway;

class Sensor extends BaseController
{
    /**
     * 接收传感器数据（POST）
     * 传感器通过 HTTP POST 发送数据到此接口
     */
    public function receive()
    {
        $data = input('post.');
        
        // 验证数据格式
        if (!$this->validateSensorData($data)) {
            return json(['code' => 400, 'msg' => 'Invalid data']);
        }
        
        // 处理数据
        $processedData = $this->processSensorData($data);
        
        // 推送到前端
        Gateway::$registerAddress = '127.0.0.1:1236';
        Gateway::sendToAll(json_encode([
            'type' => 'sensor_data',
            'timestamp' => time(),
            'heartRate' => $processedData['heartRate'],
            'emg' => $processedData['emg']
        ]));
        
        return json(['code' => 200, 'msg' => 'OK']);
    }
}
```

---

### 三、信号处理层（数据处理）

需要处理：
1. 滤波去噪
2. 特征提取
3. 数据格式转换

#### 1. 创建信号处理服务类

```php
// app/service/SignalProcessor.php
<?php
namespace app\service;

class SignalProcessor
{
    /**
     * 处理原始心电数据
     * @param array $rawECG 原始心电信号数组
     * @return int 计算出的心率值 (bpm)
     */
    public function processECG(array $rawECG): int
    {
        // 1. 滤波去噪（去除工频干扰、基线漂移）
        $filtered = $this->filterECG($rawECG);
        
        // 2. 检测 R 波峰值
        $rPeaks = $this->detectRPeaks($filtered);
        
        // 3. 计算心率（根据 R-R 间期）
        $heartRate = $this->calculateHeartRate($rPeaks);
        
        return $heartRate;
    }
    
    /**
     * 处理原始肌电数据
     * @param array $rawEMG 原始肌电信号数组
     * @return array 处理后的肌电数据
     */
    public function processEMG(array $rawEMG): array
    {
        // 1. 高通滤波（去除低频噪声）
        $filtered = $this->highPassFilter($rawEMG, 20); // 20Hz 高通
        
        // 2. 整流（取绝对值）
        $rectified = array_map('abs', $filtered);
        
        // 3. 低通滤波（平滑处理）
        $smoothed = $this->lowPassFilter($rectified, 5); // 5Hz 低通
        
        // 4. 归一化（可选）
        $normalized = $this->normalize($smoothed, -100, 100);
        
        return $normalized;
    }
    
    /**
     * 简单移动平均滤波
     */
    private function movingAverageFilter(array $data, int $window = 5): array
    {
        $filtered = [];
        $count = count($data);
        
        for ($i = 0; $i < $count; $i++) {
            $start = max(0, $i - $window);
            $end = min($count - 1, $i + $window);
            $sum = array_sum(array_slice($data, $start, $end - $start + 1));
            $filtered[] = $sum / ($end - $start + 1);
        }
        
        return $filtered;
    }
    
    /**
     * 检测 R 波峰值（简化版）
     */
    private function detectRPeaks(array $ecg): array
    {
        $peaks = [];
        $threshold = max($ecg) * 0.7; // 阈值设为最大值的70%
        
        for ($i = 1; $i < count($ecg) - 1; $i++) {
            if ($ecg[$i] > $ecg[$i-1] && 
                $ecg[$i] > $ecg[$i+1] && 
                $ecg[$i] > $threshold) {
                $peaks[] = $i;
            }
        }
        
        return $peaks;
    }
    
    /**
     * 计算心率
     */
    private function calculateHeartRate(array $rPeaks): int
    {
        if (count($rPeaks) < 2) {
            return 0;
        }
        
        // 计算平均 R-R 间期（假设采样率 250Hz）
        $samplingRate = 250;
        $intervals = [];
        for ($i = 1; $i < count($rPeaks); $i++) {
            $intervals[] = ($rPeaks[$i] - $rPeaks[$i-1]) / $samplingRate;
        }
        
        $avgInterval = array_sum($intervals) / count($intervals);
        $heartRate = round(60 / $avgInterval);
        
        return max(40, min(200, $heartRate)); // 限制在合理范围
    }
}
```

#### 2. 使用 Python 进行高级信号处理（推荐）

对于复杂信号处理，建议使用 Python：

```python
# signal_processor.py
import numpy as np
from scipy import signal
from scipy.signal import butter, filtfilt

def process_ecg(raw_ecg, sampling_rate=250):
    """处理心电信号"""
    # 1. 带通滤波 (0.5-40 Hz)
    b, a = butter(4, [0.5, 40], btype='band', fs=sampling_rate)
    filtered = filtfilt(b, a, raw_ecg)
    
    # 2. 检测 R 波
    peaks, _ = signal.find_peaks(filtered, height=np.max(filtered)*0.7, distance=sampling_rate*0.4)
    
    # 3. 计算心率
    if len(peaks) > 1:
        rr_intervals = np.diff(peaks) / sampling_rate
        heart_rate = int(60 / np.mean(rr_intervals))
    else:
        heart_rate = 0
    
    return heart_rate, filtered

def process_emg(raw_emg, sampling_rate=1000):
    """处理肌电信号"""
    # 1. 高通滤波 (20 Hz)
    b, a = butter(4, 20, btype='high', fs=sampling_rate)
    filtered = filtfilt(b, a, raw_emg)
    
    # 2. 整流
    rectified = np.abs(filtered)
    
    # 3. 低通滤波 (5 Hz)
    b, a = butter(4, 5, btype='low', fs=sampling_rate)
    smoothed = filtfilt(b, a, rectified)
    
    # 4. 归一化到 -100 到 100
    normalized = (smoothed - np.mean(smoothed)) / np.std(smoothed) * 50
    
    return normalized.tolist()
```

---

### 四、数据格式转换

创建统一的数据格式转换器：

```php
// app/service/SensorDataConverter.php
<?php
namespace app\service;

class SensorDataConverter
{
    /**
     * 将原始传感器数据转换为标准格式
     * @param array $rawData 原始数据（格式取决于传感器）
     * @return array 标准格式数据
     */
    public function convert(array $rawData): array
    {
        $processor = new SignalProcessor();
        
        // 根据传感器类型处理
        if (isset($rawData['ecg_raw'])) {
            // 心电原始数据
            $heartRate = $processor->processECG($rawData['ecg_raw']);
        } elseif (isset($rawData['heartRate'])) {
            // 传感器已计算心率
            $heartRate = (int)$rawData['heartRate'];
        } else {
            $heartRate = 0;
        }
        
        if (isset($rawData['emg_raw'])) {
            // 肌电原始数据
            $emg = $processor->processEMG($rawData['emg_raw']);
        } elseif (isset($rawData['emg'])) {
            // 传感器已处理肌电
            $emg = $rawData['emg'];
        } else {
            $emg = [];
        }
        
        return [
            'type' => 'sensor_data',
            'timestamp' => time(),
            'heartRate' => $heartRate,
            'emg' => $emg,
            'raw' => $rawData // 可选：保留原始数据用于调试
        ];
    }
}
```

---

### 五、完整的数据流架构

```
┌─────────────────────────────────────────┐
│         真实传感器硬件                    │
│  (串口/USB/蓝牙/WiFi)                    │
└──────────────┬──────────────────────────┘
               │ 原始数据
               │
┌──────────────▼──────────────────────────┐
│      数据采集层 (Python/Node.js)         │
│  - 读取串口/USB/蓝牙数据                 │
│  - 初步解析和验证                         │
└──────────────┬──────────────────────────┘
               │ JSON 格式数据
               │
┌──────────────▼──────────────────────────┐
│      PHP 接收层 (Command/API)           │
│  - 接收数据                               │
│  - 调用信号处理服务                       │
└──────────────┬──────────────────────────┘
               │ 处理后的数据
               │
┌──────────────▼──────────────────────────┐
│      信号处理层 (SignalProcessor)        │
│  - 滤波去噪                               │
│  - 特征提取                               │
│  - 数据格式转换                           │
└──────────────┬──────────────────────────┘
               │ 标准格式数据
               │
┌──────────────▼──────────────────────────┐
│      WebSocket 推送层                    │
│  - GatewayClient::sendToAll()            │
└──────────────┬──────────────────────────┘
               │
┌──────────────▼──────────────────────────┐
│      前端可视化                           │
│  - 实时图表显示                           │
│  - 数据指标计算                           │
└──────────────────────────────────────────┘
```

---

### 六、需要的工具和库

#### PHP 端

```bash
# 串口通信（可选）
composer require php-serial/php-serial

# 或使用 exec() 调用 Python 脚本
```

#### Python 端（推荐）

```bash
pip install pyserial      # 串口通信
pip install numpy         # 数值计算
pip install scipy         # 信号处理
pip install matplotlib    # 可视化（调试用）
```

#### 硬件驱动

- Windows：安装传感器厂商提供的串口/USB 驱动
- Linux：通常自动识别，可能需要权限：`sudo usermod -a -G dialout $USER`

---

### 七、实施步骤建议

1. 阶段 1：硬件对接
   - 确定传感器接口类型（串口/USB/蓝牙）
   - 获取传感器数据协议文档
   - 编写数据读取脚本（Python 推荐）

2. 阶段 2：数据接收
   - 创建 PHP Command 或 API 接口
   - 实现数据接收和初步解析
   - 测试数据接收是否正常

3. 阶段 3：信号处理
   - 实现滤波算法
   - 实现特征提取（心率计算、EMG 处理）
   - 测试处理结果准确性

4. 阶段 4：集成测试
   - 替换模拟数据生成器
   - 测试完整数据流
   - 优化处理性能

---

### 八、注意事项

1. 采样率：确保采样率足够（心电建议 ≥250Hz，肌电建议 ≥1000Hz）
2. 数据同步：多传感器数据需要时间戳同步
3. 错误处理：传感器断线、数据异常的处理
4. 性能优化：高频数据处理可能影响性能，考虑异步处理
5. 数据存储：考虑存储原始数据用于后续分析

需要我帮你创建具体的代码文件吗？我可以创建：
- `SignalProcessor.php` 信号处理服务类
- `SensorDataConverter.php` 数据转换器
- `SerialSensorReader.php` 串口读取命令
- Python 数据采集脚本模板