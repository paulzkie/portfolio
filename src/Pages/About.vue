<template>
  <AppLayout>
    <section class="about-section">
      <div class="page-glow" aria-hidden="true" />
      <div class="container-lg">
        <!-- Header + intro -->
        <header class="page-header">
          <span class="eyebrow">About</span>
          <h1 class="page-title">About <span class="gradient-text">Me</span></h1>
        </header>

        <div v-reveal class="about-intro glass-card">
          <div class="intro-accent" aria-hidden="true">👋</div>
          <div class="intro-content">
            <p class="lead">{{ summary ?? `I'm a passionate full-stack developer with expertise in modern web technologies. I love building scalable, user-friendly applications that solve real-world problems.` }}</p>
            <p v-if="!summary">
              With a strong foundation in both frontend and backend development, I specialize in creating
              seamless user experiences and robust server-side solutions. My journey in tech has been driven
              by curiosity and a commitment to continuous learning.
            </p>
          </div>
        </div>

        <!-- Key Projects -->
        <div class="block">
          <div v-reveal class="block-head">
            <h2 class="section-heading">Key <span class="gradient-text">Projects</span></h2>
          </div>
          <div class="projects-list">
            <article
              v-for="(p, idx) in projects"
              :key="idx"
              v-reveal="(idx % 3) * 90"
              class="key-project"
            >
              <span class="kp-index">{{ String(idx + 1).padStart(2, '0') }}</span>
              <h3 class="project-title">{{ p.title }}</h3>
              <p class="project-description">{{ p.description }}</p>
            </article>
            <div v-if="!projects || projects.length === 0" class="key-project">
              <p class="project-description">No projects added yet.</p>
            </div>
          </div>
        </div>

        <!-- Skills -->
        <div class="block">
          <div v-reveal class="block-head">
            <h2 class="section-heading">Tech stack <span class="gradient-text">&amp; tools</span></h2>
            <p class="stack-summary">
              <strong>{{ skills.length }}</strong> technologies across
              <strong>{{ skillsByCategory.length }}</strong> areas
            </p>
          </div>
          <div class="skills-grid">
            <div
              v-for="(group, i) in skillsByCategory"
              :key="group.category"
              v-reveal="(i % 3) * 90"
              class="skills-cell"
            >
              <SkillGroup :category="group.category" :skills="group.skills" />
            </div>
          </div>
        </div>

        <!-- Experience -->
        <div class="block">
          <div v-reveal class="block-head">
            <h2 class="section-heading"><span class="gradient-text">Experience</span></h2>
          </div>
          <div ref="timelineEl" class="timeline" :style="{ '--progress': timelineProgress }">
            <span class="timeline-line" aria-hidden="true" />
            <div
              v-for="(exp, idx) in experiences"
              :key="idx"
              v-reveal="80"
              class="timeline-item"
            >
              <div class="timeline-marker" aria-hidden="true" />
              <div class="timeline-content">
                <span class="timeline-date">{{ exp.range }}</span>
                <h3>{{ exp.title }}</h3>
                <p v-if="exp.company" class="timeline-company">{{ exp.company }}</p>
                <p class="timeline-description">{{ exp.description }}</p>
              </div>
            </div>

            <div v-if="!experiences || experiences.length === 0" class="timeline-item">
              <div class="timeline-marker" aria-hidden="true" />
              <div class="timeline-content">
                <h3>No experience added</h3>
                <p class="timeline-description">Your professional experience will appear here.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import SkillGroup from '@/Components/SkillGroup.vue'

const props = defineProps({
  skills: {
    type: Array,
    required: true,
  },
  experiences: {
    type: Array,
    required: false,
  },
  summary: {
    type: String,
    required: false,
  },
  projects: {
    type: Array,
    required: false,
  },
})

const skillsByCategory = computed(() => {
  const grouped = {}
  props.skills.forEach(skill => {
    if (!grouped[skill.category]) {
      grouped[skill.category] = []
    }
    grouped[skill.category].push(skill)
  })
  return Object.entries(grouped).map(([category, skills]) => ({
    category,
    skills,
  }))
})

// Timeline line "draws" as you scroll through it
const timelineEl = ref(null)
const timelineProgress = ref(0)
let ticking = false

const updateProgress = () => {
  ticking = false
  const el = timelineEl.value
  if (!el) return
  const rect = el.getBoundingClientRect()
  const viewportAnchor = window.innerHeight * 0.75
  const progress = (viewportAnchor - rect.top) / Math.max(rect.height, 1)
  timelineProgress.value = Math.min(1, Math.max(0, progress))
}

const onScroll = () => {
  if (!ticking) {
    ticking = true
    requestAnimationFrame(updateProgress)
  }
}

onMounted(() => {
  if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
    timelineProgress.value = 1
    return
  }
  updateProgress()
  window.addEventListener('scroll', onScroll, { passive: true })
  window.addEventListener('resize', onScroll)
})

onBeforeUnmount(() => {
  window.removeEventListener('scroll', onScroll)
  window.removeEventListener('resize', onScroll)
})
</script>

<style scoped>
.about-section {
  position: relative;
  overflow: hidden;
  padding: 64px 0 96px;
  background: var(--surface-alt);
}

.container-lg {
  position: relative;
}

/* ---------- Header ---------- */
.page-header {
  margin-bottom: 2rem;
  animation: rise-in 0.6s var(--ease-out) both;
}

.page-title {
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 800;
  letter-spacing: -0.02em;
  line-height: 1.1;
  color: var(--ink);
}

/* ---------- Intro ---------- */
.about-intro {
  display: flex;
  gap: 1.5rem;
  align-items: flex-start;
  padding: 2rem 2.25rem;
  margin-bottom: 4.5rem;
}

.intro-accent {
  flex-shrink: 0;
  display: grid;
  place-items: center;
  width: 56px;
  height: 56px;
  border-radius: 16px;
  background: var(--gradient-brand);
  font-size: 1.6rem;
  box-shadow: 0 10px 24px -10px rgba(255, 20, 147, 0.7);
  animation: wave 2.8s ease-in-out infinite;
  transform-origin: 70% 70%;
}

.intro-content .lead {
  font-size: 1.2rem;
  font-weight: 500;
  line-height: 1.7;
  color: var(--ink);
  margin-bottom: 0.75rem;
}

.intro-content p {
  color: var(--ink-soft);
  line-height: 1.75;
  margin: 0;
}

/* ---------- Blocks ---------- */
.block {
  margin-bottom: 4.5rem;
}

.block-head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.75rem;
}

/* ---------- Key projects ---------- */
.projects-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.25rem;
}

.key-project {
  position: relative;
  height: 100%;
  padding: 1.5rem 1.5rem 1.6rem;
  border-radius: var(--radius);
  background: #fff;
  border: 1px solid var(--line);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
  transition: transform 0.3s var(--ease-out), box-shadow 0.3s ease, border-color 0.3s ease;
}

.key-project::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  background: var(--gradient-brand);
  transform: scaleY(0);
  transform-origin: top;
  transition: transform 0.35s var(--ease-out);
}

.key-project:hover {
  transform: translateY(-4px);
  border-color: rgba(255, 20, 147, 0.35);
  box-shadow: var(--shadow-pink);
}

.key-project:hover::before {
  transform: scaleY(1);
}

.kp-index {
  display: block;
  margin-bottom: 0.5rem;
  font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--pink);
}

.project-title {
  font-size: 1.1rem;
  font-weight: 800;
  color: var(--ink);
  margin-bottom: 0.45rem;
}

.project-description {
  color: var(--ink-soft);
  font-size: 0.95rem;
  line-height: 1.6;
  margin: 0;
}

/* ---------- Skills ---------- */
.stack-summary {
  margin: 0;
  color: var(--muted);
  font-size: 0.95rem;
}

.stack-summary strong {
  color: var(--pink);
}

/* Masonry-style columns so cards of different heights pack neatly */
.skills-grid {
  columns: 3 320px;
  column-gap: 1.25rem;
}

.skills-cell {
  break-inside: avoid;
  margin-bottom: 1.25rem;
}

/* ---------- Timeline ---------- */
.timeline {
  position: relative;
  padding-left: 2.5rem;
}

.timeline-line {
  position: absolute;
  left: 11px;
  top: 6px;
  bottom: 6px;
  width: 2px;
  border-radius: 2px;
  background: #e6e6ea;
  overflow: hidden;
}

.timeline-line::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, var(--pink), var(--violet));
  transform: scaleY(var(--progress, 0));
  transform-origin: top;
  transition: transform 0.15s linear;
}

.timeline-item {
  position: relative;
  margin-bottom: 1.5rem;
}

.timeline-item:last-child {
  margin-bottom: 0;
}

.timeline-marker {
  position: absolute;
  left: calc(-2.5rem + 4px);
  top: 1.6rem;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: #fff;
  border: 3px solid var(--pink);
  box-shadow: 0 0 0 5px rgba(255, 20, 147, 0.12);
}

.timeline-content {
  padding: 1.4rem 1.6rem;
  border-radius: var(--radius);
  background: #fff;
  border: 1px solid var(--line);
  box-shadow: var(--shadow-sm);
  transition: transform 0.3s var(--ease-out), border-color 0.3s ease, box-shadow 0.3s ease;
}

.timeline-item:hover .timeline-content {
  transform: translateX(4px);
  border-color: rgba(255, 20, 147, 0.35);
  box-shadow: var(--shadow-pink);
}

.timeline-date {
  display: inline-block;
  margin-bottom: 0.5rem;
  padding: 0.2rem 0.65rem;
  border-radius: 999px;
  background: rgba(255, 20, 147, 0.1);
  color: var(--pink);
  font-size: 0.8rem;
  font-weight: 700;
}

.timeline-content h3 {
  font-size: 1.15rem;
  font-weight: 800;
  color: var(--ink);
  margin-bottom: 0.2rem;
}

.timeline-company {
  color: var(--ink);
  font-weight: 600;
  font-size: 0.95rem;
  margin-bottom: 0.5rem;
}

.timeline-description {
  color: var(--ink-soft);
  line-height: 1.65;
  margin: 0;
}

@keyframes wave {
  0%, 60%, 100% { transform: rotate(0deg); }
  10%, 30% { transform: rotate(14deg); }
  20% { transform: rotate(-8deg); }
  40% { transform: rotate(-4deg); }
  50% { transform: rotate(10deg); }
}

@media (max-width: 768px) {
  .about-section {
    padding: 40px 0 64px;
  }

  .about-intro {
    flex-direction: column;
    padding: 1.5rem;
    margin-bottom: 3rem;
  }

  .block {
    margin-bottom: 3rem;
  }

  .skills-grid,
  .projects-list {
    grid-template-columns: 1fr;
  }

  .timeline {
    padding-left: 2rem;
  }

  .timeline-marker {
    left: calc(-2rem + 4px);
  }
}

@media (prefers-reduced-motion: reduce) {
  .page-header,
  .intro-accent {
    animation: none;
  }

  .key-project,
  .key-project::before,
  .timeline-content,
  .timeline-line::after {
    transition: none;
  }
}
</style>
