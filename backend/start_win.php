<?php
/**
 * GatewayWorker Windows 启动文件
 * 
 * 注意：Windows 环境下，Workerman 不支持在同一个文件中启动多个 Worker
 * 请使用以下方式之一启动：
 * 
 * 方式1（推荐）：双击运行 start_all_win.bat 批处理文件
 * 方式2：分别打开三个命令行窗口，依次运行：
 *   - php start_register_win.php
 *   - php start_gateway_win.php  
 *   - php start_businessworker_win.php
 */

echo "===========================================\n";
echo "Windows 环境启动说明\n";
echo "===========================================\n";
echo "\n";
echo "由于 Windows 限制，请使用以下方式启动：\n";
echo "\n";
echo "方式1（推荐）：双击运行 start_all_win.bat\n";
echo "方式2：分别运行以下三个命令（需要三个命令行窗口）：\n";
echo "  1. php start_register_win.php\n";
echo "  2. php start_gateway_win.php\n";
echo "  3. php start_businessworker_win.php\n";
echo "\n";
echo "===========================================\n";

