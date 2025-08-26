<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import { object, string } from 'zod'
import { useField } from 'vee-validate'
import { useValidatedForm } from '../../composables/useValidatedForm'
import { Button } from '../../components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../../components/ui/card'
import { Input } from '../../components/ui/input'
import { Label } from '../../components/ui/label'
import { ArrowLeft, Save, AlertCircle, FileImage, Pencil } from 'lucide-vue-next'
import AppLayout from '../../layouts/AppLayout.vue'
import { ref, onBeforeUnmount, watch, computed } from 'vue'

const props = defineProps<{
  content: {
    data: {
      id: number
      key: string
      value: string | null
      is_image: boolean
      value_url?: string | null
    }
  }
}>()

// Use a computed property to safely access the nested data
const contentData = computed(() => props.content.data ?? props.content);
const contentId = computed(() => contentData.value.id);

const breadcrumbs = [
  { title: 'System', href: route('dashboard') },
  { title: 'Content Management', href: route('content.index') },
  { title: 'Edit Content', href: route('content.edit', { content: contentId.value }) }
];

// Validation schema
const contentSchema = object({
  key: string().min(1, 'Key is required'),
  value: string().optional(),
})

const { value: keyValue, errorMessage: keyError, handleBlur: keyBlur, setValue: setKey } = useField<string>('key')
const { value: valueValue, errorMessage: valueError, handleBlur: valueBlur, setValue: setValueField } = useField<string>('value')

const valueFile = ref<File | null>(null)
const valueFilePreview = ref<string | null>(null)

const handleFileChange = (e: Event) => {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (file) {
    valueFile.value = file
    valueFilePreview.value = URL.createObjectURL(file)
    // Clear text value if uploading image, as it's now handled by the file
    setValueField('')
  }
}

onBeforeUnmount(() => {
  if (valueFilePreview.value) {
    URL.revokeObjectURL(valueFilePreview.value)
  }
})

// Watch for prop changes and set form values
watch(
  contentData,
  (newContent) => {
    if (newContent) {
      setKey(newContent.key ?? '')
      // Only set the text value if it's not an image
      setValueField(newContent.is_image ? '' : (newContent.value ?? ''))
      valueFilePreview.value = null
      valueFile.value = null
    }
  },
  { immediate: true, deep: true }
)

const {
  isSubmitting,
  getBackendError,
  clearBackendError,
  hasBackendError,
} = useValidatedForm(
  contentSchema,
  {
    key: contentData.value.key ?? '',
    value: contentData.value.is_image ? '' : (contentData.value.value ?? ''),
  },
  route('content.update', { content: contentId.value })
)

const submit = () => {
  const formData = new FormData()
  formData.append('key', keyValue.value)
  // If it's not an image, send the text value. Otherwise, send empty.
  formData.append('value', contentData.value.is_image ? '' : (valueValue.value ?? ''))
  formData.append('_method', 'PUT')
  if (valueFile.value) {
    formData.append('value_file', valueFile.value)
  }

  router.post(route('content.update', { content: contentId.value }), formData, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      router.visit(route('content.index'))
    },
  })
}
</script>

<template>
  <Head :title="`Edit Content: ${keyValue}`" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
      <div class="flex items-center gap-4 mb-8">
        <Link :href="route('content.index')" class="inline-flex items-center justify-center rounded-md text-sm font-medium border h-10 w-10">
          <ArrowLeft class="h-4 w-4" />
        </Link>
        <div>
          <h1 class="text-3xl font-bold tracking-tight">Edit Content</h1>
          <p class="text-muted-foreground">Update the content value or image</p>
        </div>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <Card>
          <CardHeader>
            <CardTitle class="flex items-center gap-2">
              <Pencil class="h-5 w-5 text-primary" />
              Content Information
            </CardTitle>
            <CardDescription>Edit the content's key, value, or image.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-6">
            <!-- Key -->
            <div>
              <Label for="key">Key</Label>
              <Input
                id="key"
                v-model="keyValue"
                @blur="keyBlur"
                @input="clearBackendError('key')"
                :class="(keyError || hasBackendError('key')) ? 'border-destructive' : ''"
                placeholder="Enter content key"
              />
              <p v-if="keyError || getBackendError('key')" class="text-sm text-destructive flex items-center gap-1 mt-1">
                <AlertCircle class="h-3 w-3" />
                {{ keyError || getBackendError('key') }}
              </p>
            </div>

            <!-- Value (Text or Image) -->
            <div v-if="contentData.is_image">
              <Label class="text-sm font-medium flex items-center gap-2">
                <FileImage class="h-4 w-4" />
                Value (Image)
              </Label>
              <div class="flex items-center gap-6 mb-2">
                <div class="relative w-32 h-32">
                  <img
                    v-if="valueFilePreview"
                    :src="valueFilePreview"
                    alt="Image preview"
                    class="w-32 h-32 rounded object-cover border"
                  />
                  <img
                    v-else-if="contentData.value_url"
                    :src="contentData.value_url"
                    alt="Current image"
                    class="w-32 h-32 rounded object-cover border"
                  />
                  <div v-else class="w-32 h-32 rounded bg-muted flex items-center justify-center">
                    <FileImage class="h-8 w-8 text-muted-foreground" />
                  </div>
                </div>
                <div class="flex-1">
                  <input
                    id="value_file"
                    type="file"
                    accept="image/*"
                    @change="handleFileChange"
                    class="mt-1"
                  />
                  <p class="text-sm text-muted-foreground">
                    Upload a new image to replace the current one.
                  </p>
                </div>
              </div>
            </div>
            <div v-else>
              <Label for="value">Value (Text)</Label>
              <textarea
                id="value"
                v-model="valueValue"
                @blur="valueBlur"
                @input="clearBackendError('value')"
                class="block w-full mt-1 rounded-md border border-input p-2 text-sm shadow-sm focus:ring-2 focus:ring-primary"
                rows="3"
                placeholder="Enter value (e.g. link, description, etc.)"
              ></textarea>
              <p v-if="valueError || getBackendError('value')" class="text-sm text-destructive flex items-center gap-1 mt-1">
                <AlertCircle class="h-3 w-3" />
                {{ valueError || getBackendError('value') }}
              </p>
            </div>
          </CardContent>
        </Card>
       <div class="flex items-center justify-between pt-6">
          <Link :href="route('content.index')">
            <Button variant="outline" type="button">Cancel</Button>
          </Link>
          <Button type="submit" :disabled="isSubmitting" class="gap-2">
            <Save class="h-4 w-4" />
            {{ isSubmitting ? 'Updating...' : 'Update Content' }}
          </Button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>