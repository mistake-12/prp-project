<template>
  <view class="data-table-container">
    <!-- 表格头部 -->
    <view class="table-header">
      <view 
        v-for="(column, index) in columns" 
        :key="index"
        class="table-header-cell"
        :style="{ width: column.width || 'auto' }"
        @click="handleSort(column.key)"
      >
        <text class="header-text">{{ column.title }}</text>
        <text v-if="sortKey === column.key" class="sort-icon">
          {{ sortOrder === 'asc' ? '↑' : '↓' }}
        </text>
      </view>
    </view>
    
    <!-- 表格内容 -->
    <scroll-view class="table-body" scroll-y :style="{ maxHeight: maxHeight }">
      <view 
        v-for="(row, rowIndex) in paginatedData" 
        :key="rowIndex"
        class="table-row"
      >
        <view 
          v-for="(column, colIndex) in columns" 
          :key="colIndex"
          class="table-cell"
          :style="{ width: column.width || 'auto' }"
        >
          <text class="cell-text">{{ row[column.key] }}</text>
        </view>
      </view>
    </scroll-view>
    
    <!-- 分页控件 -->
    <view class="table-pagination" v-if="showPagination">
      <view class="pagination-info">
        <text>共 {{ total }} 条，第 {{ currentPage }} / {{ totalPages }} 页</text>
      </view>
      <view class="pagination-controls">
        <button 
          class="page-btn" 
          :disabled="currentPage === 1"
          @click="goToPage(currentPage - 1)"
        >
          上一页
        </button>
        <button 
          class="page-btn" 
          :disabled="currentPage === totalPages"
          @click="goToPage(currentPage + 1)"
        >
          下一页
        </button>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  name: 'DataTable',
  props: {
    columns: {
      type: Array,
      required: true
    },
    data: {
      type: Array,
      default: () => []
    },
    pageSize: {
      type: Number,
      default: 10
    },
    showPagination: {
      type: Boolean,
      default: true
    },
    maxHeight: {
      type: String,
      default: '600rpx'
    }
  },
  data() {
    return {
      currentPage: 1,
      sortKey: '',
      sortOrder: 'asc' // 'asc' or 'desc'
    }
  },
  computed: {
    sortedData() {
      if (!this.sortKey) return this.data
      
      const sorted = [...this.data].sort((a, b) => {
        const aVal = a[this.sortKey]
        const bVal = b[this.sortKey]
        
        if (this.sortOrder === 'asc') {
          return aVal > bVal ? 1 : -1
        } else {
          return aVal < bVal ? 1 : -1
        }
      })
      
      return sorted
    },
    total() {
      return this.sortedData.length
    },
    totalPages() {
      return Math.ceil(this.total / this.pageSize)
    },
    paginatedData() {
      const start = (this.currentPage - 1) * this.pageSize
      const end = start + this.pageSize
      return this.sortedData.slice(start, end)
    }
  },
  methods: {
    handleSort(key) {
      if (this.sortKey === key) {
        // 切换排序顺序
        this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc'
      } else {
        // 新的排序字段
        this.sortKey = key
        this.sortOrder = 'asc'
      }
      this.currentPage = 1 // 重置到第一页
    },
    goToPage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page
      }
    }
  }
}
</script>

<style scoped>
.data-table-container {
  width: 100%;
  display: flex;
  flex-direction: column;
  background-color: rgba(18, 67, 53, 1);
  border-radius: 12rpx;
  overflow: hidden;
  border: 1rpx solid rgba(255, 255, 255, 0.1);
  flex: 1;
  min-height: 0;
  height: 100%;
}

.table-header {
  display: flex;
  background-color: rgba(255, 255, 255, 0.05);
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.1);
}

.table-header-cell {
  flex: 1;
  padding: 20rpx;
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  user-select: none;
}

.header-text {
  font-size: 28rpx;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.9);
}

.sort-icon {
  font-size: 24rpx;
  color: #0e9d60;
  margin-left: 10rpx;
}

.table-body {
  flex: 1;
  min-height: 0;
  overflow-y: auto;
}

.table-row {
  display: flex;
  border-bottom: 1rpx solid rgba(255, 255, 255, 0.05);
}

.table-row:last-child {
  border-bottom: none;
}

.table-row:hover {
  background-color: rgba(255, 255, 255, 0.03);
}

.table-cell {
  flex: 1;
  padding: 20rpx;
  display: flex;
  align-items: center;
}

.cell-text {
  font-size: 26rpx;
  color: rgba(255, 255, 255, 0.8);
}

.table-pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15rpx 20rpx;
  background-color: rgba(255, 255, 255, 0.03);
  border-top: 1rpx solid rgba(255, 255, 255, 0.1);
}

.pagination-info {
  font-size: 22rpx;
  color: rgba(255, 255, 255, 0.7);
}

.pagination-controls {
  display: flex;
  gap: 15rpx;
}

.page-btn {
  padding: 6rpx 20rpx;
  background-color: #0e9d60;
  color: white;
  border: none;
  border-radius: 6rpx;
  font-size: 20rpx;
  cursor: pointer;
  height: auto;
  line-height: 1.2;
}

.page-btn:disabled {
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.3);
  cursor: not-allowed;
}

.page-btn:not(:disabled):active {
  background-color: #0a643e;
}
</style>

