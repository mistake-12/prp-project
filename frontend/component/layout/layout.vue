

<template>
  <view class="global-layout">
    <!-- 顶部固定栏 -->
    <top-header />
    
    <!-- 左侧导航栏 -->
    <sidebar />
    
    <!-- 右侧内容区域 -->
    <view class="content-wrapper" :style="contentStyle">
      <slot></slot>
    </view>
  </view>
</template>

<script>
import sidebar from '@/component/sidebar/sidebar.vue'
import topHeader from '@/component/top-header/top-header.vue'

export default {
  name: "GlobalLayout",
  components: {
    sidebar,
    topHeader
  },
  computed: {
    contentStyle() {
      return {
        marginLeft: '196px',
        marginTop: '110rpx', // 为顶部栏留出空间
        minHeight: 'calc(100vh - 110rpx)' // 减去顶部栏高度
      }
    }
  }
}
</script>

<style scoped>
	
page {
	background-color: #002918;
}
	
.global-layout {
  position: relative;
  width: 100%;
  min-height: 100vh;
}

.content-wrapper {
  flex: 1;
  background-color: #002918;
  transition: all 0.3s ease;
}
</style>