<template>
  <AppLayout>
    <section class="py-5">
      <div class="container">
        <Link href="/projects" class="btn btn-outline-secondary mb-4">← Back to Projects</Link>
        
        <div class="row">
          <div class="col-lg-8">
            <div v-if="project.image" class="project-image-wrap mb-4" :class="{ 'project-image-wrap--dark': project.image_bg === 'dark' }">
              <img :src="project.image" class="project-image" :alt="project.title">
            </div>
            
            <h1 class="mb-3">{{ project.title }}</h1>
            
            <div class="mb-4">
              <span class="badge bg-secondary me-2">{{ project.category }}</span>
              <span v-for="tech in project.tech_stack" :key="tech" class="badge bg-primary me-2">
                {{ tech }}
              </span>
            </div>

            <div class="mb-4">
              <h5>Description</h5>
              <p>{{ project.description }}</p>
            </div>

            <div class="mb-4">
              <h5>Links</h5>
              <div class="d-flex gap-2">
                <a v-if="project.demo_url" :href="project.demo_url" target="_blank" class="btn btn-primary">
                  View Demo
                </a>
                <a v-if="project.repo_url" :href="project.repo_url" target="_blank" class="btn btn-outline-primary">
                  View Repository
                </a>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Project Details</h5>
                <dl class="row">
                  <dt class="col-sm-6">Category:</dt>
                  <dd class="col-sm-6">{{ project.category }}</dd>
                  
                  <dt class="col-sm-6">Featured:</dt>
                  <dd class="col-sm-6">
                    <span v-if="project.featured" class="badge bg-success">Yes</span>
                    <span v-else class="badge bg-secondary">No</span>
                  </dd>
                  
                  <template v-if="formatYear(project.created_at)">
                    <dt class="col-sm-6">Year:</dt>
                    <dd class="col-sm-6">{{ formatYear(project.created_at) }}</dd>
                  </template>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
  project: {
    type: Object,
    required: true,
  },
})

// Year only, read from the "YYYY-..." text so time zones can't shift it to the previous year
const formatYear = (date) => {
  const match = /^(\d{4})/.exec(String(date ?? ''))
  return match ? match[1] : ''
}
</script>

<style scoped>
.project-image-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 260px;
  max-height: 420px;
  padding: 1.5rem;
  background: #fff;
  border: 1px solid #e5e5e5;
  border-radius: 0.5rem;
  overflow: hidden;
}

.project-image-wrap--dark {
  background: #111;
  border-color: #111;
}

.project-image {
  width: 100%;
  max-width: 100%;
  max-height: 360px;
  object-fit: contain;
  display: block;
}

@media (max-width: 768px) {
  .project-image-wrap {
    min-height: 180px;
    max-height: 300px;
    padding: 1rem;
  }

  .project-image {
    max-height: 240px;
  }
}
</style>
