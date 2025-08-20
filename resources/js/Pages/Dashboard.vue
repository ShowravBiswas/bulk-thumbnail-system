<script setup>
import { router, usePage } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  images: Object,
  filters: Object
})

const page = usePage()
const errors = computed(() => page.props.errors)

const urls = ref('')

// form submit
function submitForm() {
  router.post(route('submissions.store'), { urls: urls.value })
}

// filter change
function filterByStatus(status) {
  router.get(route('dashboard'), { status })    
}
</script>

<template>
  <div class="p-6">
    <h2 class="text-xl font-bold mb-4">Submit Image URLs</h2>

    <form @submit.prevent="submitForm" class="space-y-3">
      <textarea v-model="urls" rows="6" class="w-full border rounded p-2" placeholder="One URL per line"></textarea>
       <!-- Error message show -->
        <div v-if="errors.urls" class="text-red-600 text-sm mt-2">
        {{ errors.urls }}
        </div>
      <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Generate Thumbnails</button>
    </form>

    <hr class="my-6" />

    <h2 class="text-xl font-bold mb-4">Your Images</h2>

    <div class="space-x-3 mb-4">
      <button @click="filterByStatus('')" class="underline">All</button>
      <button @click="filterByStatus('processed')" class="underline">Processed</button>
      <button @click="filterByStatus('pending')" class="underline">Pending</button>
      <button @click="filterByStatus('failed')" class="underline">Failed</button>
    </div>

    <table class="w-full border">
      <thead>
        <tr class="bg-gray-200 text-left">
          <th class="p-2">Image URL</th>
          <th class="p-2">Status</th>
          <th class="p-2">Timestamp</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="image in images.data" :key="image.id">
          <td class="p-2">
            <img :src="image.url" :alt="`Image ${image.id}`" class="h-20 w-20 object-cover rounded" />
          </td>
          <td class="p-2 capitalize">{{ image.status }}</td>
          <td class="p-2">{{ image.created_at_human }}</td>
        </tr>
        <tr v-if="images.data.length === 0">
          <td colspan="3" class="p-2 text-center">No images submitted yet.</td>
        </tr>
      </tbody>
    </table>

    <div class="mt-4 flex space-x-2">
      <button
        v-for="link in images.links"
        :key="link.label"
        :disabled="!link.url"
        v-html="link.label"
        @click="router.get(link.url)"
        class="px-3 py-1 border rounded"
        :class="{ 'bg-blue-500 text-white': link.active }"
      />
    </div>
  </div>
</template>
