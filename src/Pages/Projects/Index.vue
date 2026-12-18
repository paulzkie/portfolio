<template>
  <AppLayout>
    <section class="projects-page">
      <div class="bg-glow" aria-hidden="true" />
      <div class="container-lg">
        <header class="page-header">
          <p class="eyebrow">Portfolio</p>
          <h1 class="page-title">
            Projects
            <span class="title-accent">I've built</span>
          </h1>
          <p class="page-sub">
            Filter by category or technology. Results update instantly.
          </p>
        </header>

        <FilterBar
          v-model="filters"
          :categories="categoryOptions"
          :technologies="techOptions"
        />

        <div class="results-bar" aria-live="polite">
          <span>
            Showing <strong>{{ filtered.length }}</strong>
            {{ filtered.length === 1 ? 'project' : 'projects' }}
            <template v-if="hasActiveFilters">of {{ allProjects.length }}</template>
          </span>
          <Transition name="fade">
            <button v-if="hasActiveFilters" type="button" class="reset-btn" @click="resetFilters">
              Reset filters
            </button>
          </Transition>
        </div>

        <TransitionGroup
          tag="div"
          name="card"
          class="projects-grid"
          appear
          @before-leave="freezeLeavingCard"
        >
          <div
            v-for="(project, index) in paged"
            :key="project.id"
            class="project-item"
            :style="{ '--i': index }"
          >
            <ProjectCard :project="project" />
          </div>
        </TransitionGroup>

        <Transition name="fade">
          <div v-if="filtered.length === 0" class="empty-state">
            <div class="empty-icon" aria-hidden="true">🔍</div>
            <p>No projects match these filters.</p>
            <button type="button" class="reset-btn solid" @click="resetFilters">Show all projects</button>
          </div>
        </Transition>

        <!-- Pagination (client-side) -->
        <nav v-if="lastPage > 1" class="pagination-nav" aria-label="Page navigation">
          <button type="button" class="page-btn" :disabled="page === 1" @click="goToPage(page - 1)">
            ← Prev
          </button>
          <button
            v-for="n in lastPage"
            :key="n"
            type="button"
            class="page-btn"
            :class="{ active: n === page }"
            :aria-current="n === page ? 'page' : undefined"
            @click="goToPage(n)"
          >
            {{ n }}
          </button>
          <button type="button" class="page-btn" :disabled="page === lastPage" @click="goToPage(page + 1)">
            Next →
          </button>
        </nav>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import ProjectCard from '@/Components/ProjectCard.vue'
import FilterBar from '@/Components/FilterBar.vue'

const props = defineProps({
  projects: { type: Array, required: true },
  filters: { type: Object, default: () => ({}) },
})

const PER_PAGE = 9

const toStack = (stack) => {
  if (Array.isArray(stack)) return stack
  if (typeof stack === 'string') {
    try {
      const parsed = JSON.parse(stack)
      return Array.isArray(parsed) ? parsed : []
    } catch {
      return []
    }
  }
  return []
}

const allProjects = computed(() =>
  props.projects.map(p => ({ ...p, tech_stack: toStack(p.tech_stack) })),
)

// ---------- Filter state (seeded from the URL) ----------
const filters = ref({
  q: props.filters.q || '',
  category: props.filters.category || '',
  tech: props.filters.tech || '',
})
const page = ref(Number(props.filters.page) || 1)

// ---------- Matching rules ----------
const lower = v => String(v ?? '').toLowerCase()

const matchesCategory = (p, category) => {
  if (!category) return true
  if (p.category === category) return true
  // "Mobile responsive" web projects also count as mobile
  return category === 'mobile' && p.tech_stack.some(t => lower(t) === 'mobile responsive')
}

// Exact (case-insensitive) match for known tech names, so "Java" doesn't match "JavaScript".
// Unknown values (e.g. an old ?tech=Lara link) fall back to a substring match.
const knownTech = computed(() => new Set(allProjects.value.flatMap(p => p.tech_stack.map(lower))))
const matchesTech = (p, tech) => {
  if (!tech) return true
  const needle = lower(tech)
  return knownTech.value.has(needle)
    ? p.tech_stack.some(t => lower(t) === needle)
    : p.tech_stack.some(t => lower(t).includes(needle))
}

const matchesSearch = (p, q) => {
  const needle = lower(q).trim()
  if (!needle) return true
  return [p.title, p.description, ...p.tech_stack].some(v => lower(v).includes(needle))
}

const filtered = computed(() => {
  const { q, category, tech } = filters.value
  return allProjects.value.filter(p => matchesCategory(p, category) && matchesTech(p, tech) && matchesSearch(p, q))
})

const lastPage = computed(() => Math.max(1, Math.ceil(filtered.value.length / PER_PAGE)))
const paged = computed(() => filtered.value.slice((page.value - 1) * PER_PAGE, page.value * PER_PAGE))

// ---------- Options with live counts ----------
const categoryOptions = computed(() => {
  const { q, tech } = filters.value
  const base = allProjects.value.filter(p => matchesTech(p, tech) && matchesSearch(p, q))
  return [
    { value: '', label: 'All' },
    { value: 'web', label: 'Web' },
    { value: 'mobile', label: 'Mobile' },
    { value: 'desktop', label: 'Desktop' },
    { value: 'automation', label: 'Automation' },
  ]
    // Hide a category that has no projects at all (judged on the full list, so tabs
    // don't appear and disappear while searching); keep the one currently selected
    .filter(c => !c.value || c.value === filters.value.category || allProjects.value.some(p => matchesCategory(p, c.value)))
    .map(c => ({ ...c, count: base.filter(p => matchesCategory(p, c.value)).length }))
})

const techOptions = computed(() => {
  const counts = new Map()
  for (const p of allProjects.value) {
    for (const t of new Set(p.tech_stack)) {
      if (lower(t) === 'mobile responsive') continue
      counts.set(t, (counts.get(t) || 0) + 1)
    }
  }
  return [...counts.entries()]
    .map(([name, count]) => ({ name, count }))
    .sort((a, b) => b.count - a.count || a.name.localeCompare(b.name))
    .slice(0, 12)
})

const hasActiveFilters = computed(() => Boolean(filters.value.q || filters.value.category || filters.value.tech))

const resetFilters = () => {
  filters.value = { q: '', category: '', tech: '' }
}

const goToPage = (n) => {
  page.value = Math.min(Math.max(1, n), lastPage.value)
  document.querySelector('.projects-page')?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}

// New filters always start from page 1
watch(filters, () => { page.value = 1 }, { deep: true })
watch(lastPage, (lp) => { if (page.value > lp) page.value = lp })

// ---------- Keep the URL shareable, without a server round trip ----------
watch([filters, page], () => {
  const params = new URLSearchParams()
  const { q, category, tech } = filters.value
  if (q) params.set('q', q)
  if (category) params.set('category', category)
  if (tech) params.set('tech', tech)
  if (page.value > 1) params.set('page', String(page.value))
  const qs = params.toString()
  window.history.replaceState(window.history.state, '', `${window.location.pathname}${qs ? `?${qs}` : ''}`)
}, { deep: true })

// Leaving cards are taken out of the grid flow so the others can glide into place
const freezeLeavingCard = (el) => {
  const { offsetTop, offsetLeft, offsetWidth, offsetHeight } = el
  Object.assign(el.style, {
    position: 'absolute',
    top: `${offsetTop}px`,
    left: `${offsetLeft}px`,
    width: `${offsetWidth}px`,
    height: `${offsetHeight}px`,
  })
}
</script>

<style scoped>
.projects-page {
  position: relative;
  padding: 64px 0 80px;
  background: #fafafa;
  overflow: hidden;
}

.bg-glow {
  position: absolute;
  inset: -200px -100px auto;
  height: 520px;
  background:
    radial-gradient(40% 60% at 15% 30%, rgba(255, 20, 147, 0.14), transparent 70%),
    radial-gradient(35% 55% at 85% 10%, rgba(124, 58, 237, 0.12), transparent 70%);
  filter: blur(10px);
  pointer-events: none;
  animation: drift 14s ease-in-out infinite alternate;
}

.container-lg {
  position: relative;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

/* ---------- Header ---------- */
.page-header {
  margin-bottom: 2rem;
  animation: rise 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
}

.eyebrow {
  display: inline-block;
  margin-bottom: 0.75rem;
  padding: 0.3rem 0.8rem;
  border-radius: 999px;
  background: rgba(255, 20, 147, 0.1);
  color: #ff1493;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.page-title {
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 800;
  letter-spacing: -0.02em;
  line-height: 1.1;
  color: #111;
  margin-bottom: 0.6rem;
}

.title-accent {
  background: linear-gradient(90deg, #ff1493, #7c3aed, #ff1493);
  background-size: 200% auto;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: shine 6s linear infinite;
}

.page-sub {
  color: #666;
  font-size: 1.05rem;
}

/* ---------- Results bar ---------- */
.results-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  min-height: 36px;
  margin-bottom: 1.25rem;
  color: #666;
  font-size: 0.95rem;
}

.results-bar strong {
  color: #111;
}

.reset-btn {
  min-height: 0;
  padding: 0.4rem 0.9rem;
  border: 1.5px solid #ff1493;
  border-radius: 999px;
  background: transparent;
  color: #ff1493;
  font-weight: 600;
  font-size: 0.85rem;
  cursor: pointer;
  transition: background-color 0.15s ease, color 0.15s ease;
}

.reset-btn:hover,
.reset-btn.solid {
  background: #ff1493;
  color: #fff;
}

/* ---------- Grid + card transitions ---------- */
.projects-grid {
  position: relative;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
  gap: 2rem;
}

.card-enter-active {
  transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
  transition-delay: calc(var(--i, 0) * 45ms);
}

.card-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
  z-index: 0;
}

.card-enter-from {
  opacity: 0;
  transform: translateY(24px) scale(0.97);
}

.card-leave-to {
  opacity: 0;
  transform: scale(0.92);
}

.card-move {
  transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
}

/* ---------- Empty state ---------- */
.empty-state {
  display: grid;
  justify-items: center;
  gap: 0.75rem;
  padding: 3.5rem 1.5rem;
  border: 2px dashed rgba(255, 20, 147, 0.25);
  border-radius: 20px;
  background: rgba(255, 20, 147, 0.03);
  color: #555;
  text-align: center;
  font-size: 1.05rem;
}

.empty-icon {
  font-size: 2.5rem;
  animation: bob 2.4s ease-in-out infinite;
}

/* ---------- Pagination ---------- */
.pagination-nav {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-top: 3rem;
}

.page-btn {
  min-width: 44px;
  min-height: 44px;
  padding: 0.5rem 1rem;
  border: 1.5px solid #e3e3e8;
  border-radius: 12px;
  background: #fff;
  color: #333;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
}

.page-btn:hover:not(:disabled):not(.active) {
  border-color: #ff1493;
  color: #ff1493;
  transform: translateY(-2px);
}

.page-btn.active {
  background: linear-gradient(135deg, #ff1493 0%, #c2187a 100%);
  border-color: transparent;
  color: #fff;
  box-shadow: 0 8px 18px -6px rgba(255, 20, 147, 0.55);
}

.page-btn:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

/* ---------- Shared transitions / keyframes ---------- */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@keyframes rise {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: none; }
}

@keyframes shine {
  to { background-position: 200% center; }
}

@keyframes drift {
  from { transform: translate3d(0, 0, 0); }
  to { transform: translate3d(40px, 30px, 0); }
}

@keyframes bob {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}

@media (max-width: 768px) {
  .projects-page {
    padding: 40px 0 56px;
  }

  .container-lg {
    padding: 0 16px;
  }

  .projects-grid {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
}

@media (prefers-reduced-motion: reduce) {
  .bg-glow,
  .title-accent,
  .empty-icon,
  .page-header {
    animation: none;
  }

  .card-enter-active,
  .card-leave-active,
  .card-move {
    transition: none;
  }
}
</style>
