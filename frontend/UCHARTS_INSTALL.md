# uCharts 安装说明

为了使用图表功能，需要先安装 uCharts 图表库。

## 安装方法

### 方法一：通过 HBuilderX 插件市场安装（推荐）

1. 打开 HBuilderX
2. 点击菜单：工具 -> 插件安装
3. 搜索 "uCharts" 或 "qiun-data-charts"
4. 点击安装

### 方法二：通过 npm 安装

```bash
npm install @qiun/ucharts
```

### 方法三：手动下载

1. 访问 uni-app 插件市场：https://ext.dcloud.net.cn/plugin?id=271
2. 下载 uCharts 插件
3. 将插件文件复制到项目的 `uni_modules` 目录下

## 使用说明

安装完成后，图表组件会自动使用 uCharts 进行渲染。

如果未安装 uCharts，系统会回退到使用自定义 canvas 绘制图表。

## 注意事项

- uCharts 支持多端（H5、小程序、APP）
- 图表样式已根据设计稿进行优化
- 如需自定义图表样式，可修改 `component/chart/ucharts-area.vue` 和 `ucharts-ring.vue` 中的 `opts` 配置



