<template>
  <div class="project-card" @pointermove="trackPointer">
    <div
      class="card-image"
      :class="{ 'card-image--dark': project.image_bg === 'dark', 'card-image--cover': project.image_fit === 'cover' }"
    >
      <img
        v-if="project.image"
        :src="project.image"
        :alt="project.title"
        :class="{ loaded: imageLoaded }"
        loading="lazy"
        decoding="async"
        @load="imageLoaded = true"
        @error="imageLoaded = true"
      >
      <div v-else class="placeholder">📦</div>
    </div>
    <div class="card-content">
      <h3 class="card-title">{{ project.title }}</h3>
      <p class="card-description">{{ project.description }}</p>
      <div class="tech-stack">
        <span v-for="tech in project.tech_stack" :key="tech" class="tech-badge">
          {{ tech }}
        </span>
      </div>
      <div class="card-actions">
        <Link :href="`/projects/${project.slug}`" class="action-btn primary">View Details</Link>
        <a v-if="project.demo_url" :href="project.demo_url" target="_blank" class="action-btn secondary">Demo</a>
        <a v-if="project.repo_url" :href="project.repo_url" target="_blank" class="action-btn secondary">Repo</a>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  project: {
    type: Object,
    required: true,
  },
})

const imageLoaded = ref(false)

// Cursor-following glow: expose the pointer position to CSS
const trackPointer = (e) => {
  const rect = e.currentTarget.getBoundingClientRect()
  e.currentTarget.style.setProperty('--mx', `${e.clientX - rect.left}px`)
  e.currentTarget.style.setProperty('--my', `${e.clientY - rect.top}px`)
}
</script>

<style scoped>
.project-card {
  position: relative;
  isolation: isolate;
  background: white;
  border-radius: 20px;
  overflow: hidden;
  border: 1px solid rgba(0, 0, 0, 0.07);
  transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, border-color 0.35s ease;
  display: flex;
  flex-direction: column;
  height: 100%;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04), 0 8px 24px -12px rgba(0, 0, 0, 0.12);
}

/* Cursor-following glow (position set from ProjectCard's pointermove) */
.project-card::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 2;
  border-radius: inherit;
  background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 0%), rgba(255, 20, 147, 0.12), transparent 60%);
  opacity: 0;
  transition: opacity 0.3s ease;
  pointer-events: none;
}

.project-card:hover::before {
  opacity: 1;
}

.project-card:hover {
  border-color: rgba(255, 20, 147, 0.45);
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04), 0 24px 48px -18px rgba(255, 20, 147, 0.35);
  transform: translateY(-6px);
}

.card-image {
  width: 100%;
  height: 220px;
  background: #fff;
  border-bottom: 1px solid #f0f0f0;
  padding: 1.25rem;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  position: relative;
}

.card-image img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  opacity: 0;
  transform: scale(0.98);
  transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;
}

.card-image img.loaded {
  opacity: 1;
  transform: none;
}

.card-image--dark {
  background: #111;
  border-bottom-color: #111;
}

/* Full-bleed illustrations (e.g. workflow covers) fill the area instead of being padded like logos */
.card-image--cover {
  padding: 0;
}

.card-image--cover img {
  object-fit: cover;
}

.project-card:hover .card-image img.loaded {
  transform: scale(1.05);
}

@media (prefers-reduced-motion: reduce) {
  .project-card,
  .project-card::before,
  .card-image img {
    transition: none;
  }

  .project-card:hover,
  .project-card:hover .card-image img.loaded {
    transform: none;
  }
}

.placeholder {
  font-size: 4rem;
}

.card-content {
  padding: 1.8rem;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.card-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 0.8rem;
  line-height: 1.3;
}

.card-description {
  font-size: 0.95rem;
  color: #666;
  margin-bottom: 1.2rem;
  line-height: 1.5;
  flex: 1;
}

.tech-stack {
  display: flex;
  flex-wrap: wrap;
  gap: 0.6rem;
  margin-bottom: 1.5rem;
}

.tech-badge {
  display: inline-block;
  background: #1a1a1a;
  color: #ff1493;
  padding: 0.4rem 0.9rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  transition: all 0.3s ease;
}

.project-card:hover .tech-badge {
  background: #ff1493;
  color: white;
}

.card-actions {
  display: flex;
  gap: 0.8rem;
  flex-wrap: wrap;
}

.action-btn {
  padding: 0.6rem 1.2rem;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.9rem;
  border: none;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.3s ease;
  text-align: center;
}

.action-btn.primary {
  background: linear-gradient(135deg, #ff1493 0%, #000000 100%);
  color: white;
  flex: 1;
  min-width: 120px;
}

.action-btn.primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(255, 20, 147, 0.3);
}

.action-btn.secondary {
  background: #1a1a1a;
  color: #ff1493;
  border: 1px solid #ff1493;
}

.action-btn.secondary:hover {
  background: #ff1493;
  color: white;
  border-color: #ff1493;
}

@media (max-width: 1024px) {
  .card-image {
    height: 200px;
  }

  .card-content {
    padding: 1.5rem;
  }

  .card-title {
    font-size: 1.2rem;
  }

  .card-description {
    font-size: 0.9rem;
  }
}

@media (max-width: 768px) {
  .card-image {
    height: 180px;
  }

  .card-content {
    padding: 1.3rem;
  }

  .card-title {
    font-size: 1.1rem;
    margin-bottom: 0.6rem;
  }

  .card-description {
    font-size: 0.88rem;
    margin-bottom: 1rem;
  }

  .tech-badge {
    font-size: 0.75rem;
    padding: 0.35rem 0.8rem;
  }

  .card-actions {
    gap: 0.6rem;
  }

  .action-btn {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
  }

  .action-btn.primary {
    min-width: 110px;
  }
}

@media (max-width: 480px) {
  .card-image {
    height: 160px;
  }

  .card-content {
    padding: 1rem;
  }

  .card-title {
    font-size: 1rem;
    margin-bottom: 0.5rem;
  }

  .card-description {
    font-size: 0.85rem;
    margin-bottom: 0.8rem;
  }

  .placeholder {
    font-size: 3rem;
  }

  .tech-stack {
    gap: 0.4rem;
    margin-bottom: 1rem;
  }

  .tech-badge {
    font-size: 0.7rem;
    padding: 0.3rem 0.7rem;
  }

  .card-actions {
    flex-direction: column;
    gap: 0.5rem;
  }

  .action-btn {
    padding: 0.5rem 1rem;
    font-size: 0.8rem;
    min-height: 40px;
  }

  .action-btn.primary,
  .action-btn.secondary {
    width: 100%;
  }

  .project-card:hover {
    transform: translateY(-4px);
  }
}
</style>
