<template>
  <div
    class="flex items-center justify-between p-4 bg-white border rounded-lg hover:shadow-md transition-shadow cursor-pointer"
    @click="$emit('click')"
  >
    <div class="flex items-center space-x-4">
      <!-- File Icon -->
      <div class="flex-shrink-0 text-3xl" :style="{ color: getFileIconColor(file.extension) }">
        <font-awesome-icon :icon="getFileIcon(file.extension)" />
      </div>

      <!-- File Info -->
      <div>
        <h4 class="text-sm font-medium text-gray-900">
          {{ file.name }}
        </h4>
        <div class="mt-1 text-xs text-gray-500 space-x-3">
          <span>{{ formatFileSize(file.size) }}</span>
          <span>•</span>
          <span>{{ file.extension?.toUpperCase() || 'Unknown' }}</span>
          <span>•</span>
          <span>{{ formatDate(file.updated_at) }}</span>
          <span v-if="file.owner_name">•</span>
          <span v-if="file.owner_name">{{ file.owner_name }}</span>
        </div>
        <div v-if="file.folder_name" class="mt-1 text-xs text-gray-400 flex items-center">
          <font-awesome-icon icon="fa-solid fa-folder" class="text-xs" />
          <span class="ml-1">{{ file.folder_name }}</span>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center space-x-2">
      <n-tooltip trigger="hover">
        <template #trigger>
          <n-button
            text
            @click.stop="$emit('download')"
          >
            <font-awesome-icon icon="fa-regular fa-download" />
          </n-button>
        </template>
        Download
      </n-tooltip>
    </div>
  </div>
</template>

<script setup>
import { NButton, NTooltip } from 'naive-ui'
import FontAwesomeIcon from '@/Layouts/font-awesome-icons'

const props = defineProps({
  file: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['click', 'download'])

const getFileIcon = (extension) => {
  const ext = extension?.toLowerCase()
  
  // Documents
  if (['pdf'].includes(ext)) {
    return 'fa-regular fa-file-pdf'
  }
  if (['doc', 'docx'].includes(ext)) {
    return 'fa-regular fa-file-word'
  }
  if (['xls', 'xlsx'].includes(ext)) {
    return 'fa-regular fa-file-excel'
  }
  if (['txt', 'rtf', 'odt'].includes(ext)) {
    return 'fa-regular fa-file'
  }
  
  // Images
  if (['jpg', 'jpeg', 'png', 'gif', 'svg', 'bmp', 'webp'].includes(ext)) {
    return 'fa-regular fa-file-image'
  }
  
  // Videos
  if (['mp4', 'avi', 'mov', 'mkv', 'webm'].includes(ext)) {
    return 'fa-solid fa-file'
  }
  
  // Audio
  if (['mp3', 'wav', 'flac', 'ogg'].includes(ext)) {
    return 'fa-solid fa-file'
  }
  
  // Archives
  if (['zip', 'rar', '7z', 'tar', 'gz'].includes(ext)) {
    return 'fa-solid fa-file'
  }
  
  // Code
  if (['js', 'ts', 'php', 'py', 'java', 'css', 'html', 'vue', 'jsx'].includes(ext)) {
    return 'fa-solid fa-file'
  }
  
  return 'fa-regular fa-file'
}

const getFileIconColor = (extension) => {
  const ext = extension?.toLowerCase()
  
  if (['pdf'].includes(ext)) return '#dc2626'
  if (['doc', 'docx'].includes(ext)) return '#2563eb'
  if (['xls', 'xlsx'].includes(ext)) return '#059669'
  if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) return '#7c3aed'
  if (['mp4', 'avi', 'mov'].includes(ext)) return '#ea580c'
  if (['zip', 'rar', '7z'].includes(ext)) return '#ca8a04'
  if (['js', 'ts', 'vue', 'jsx'].includes(ext)) return '#0891b2'
  
  return '#6b7280'
}

const formatFileSize = (bytes) => {
  if (!bytes) return '0 B'
  const k = 1024
  const sizes = ['B', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

const formatDate = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  })
}
</script>