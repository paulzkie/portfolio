<template>
  <AppLayout>
    <!-- Hero -->
    <section class="hero" @pointermove="trackHero">
      <div class="hero-bg" aria-hidden="true">
        <span class="blob blob-1" />
        <span class="blob blob-2" />
        <span class="blob blob-3" />
        <span class="grid-overlay" />
        <span class="cursor-glow" />
      </div>

      <div class="container-lg">
        <div class="hero-content">
          <div class="hero-text">
            <span class="eyebrow hero-in" style="--d: 0ms">Welcome to my portfolio</span>
            <h1 class="hero-title hero-in" style="--d: 80ms">
              I build modern
              <span class="rotator">
                <Transition name="word" mode="out-in">
                  <span :key="currentWord" class="gradient-text">{{ currentWord }}</span>
                </Transition>
              </span>
            </h1>
            <p class="hero-subtitle hero-in" style="--d: 160ms">
              I'm a full-stack developer passionate about building modern web applications with cutting-edge technologies.
            </p>
            <div class="hero-buttons hero-in" style="--d: 240ms">
              <Link href="/projects" class="btn-ui btn-ui-primary">
                View My Work <span class="arrow" aria-hidden="true">→</span>
              </Link>
              <Link href="/contact" class="btn-ui btn-ui-ghost">Get In Touch</Link>
            </div>
          </div>

          <div class="hero-visual hero-in" style="--d: 200ms" aria-hidden="true">
            <div class="code-card">
              <div class="code-head">
                <span class="dot red" /><span class="dot yellow" /><span class="dot green" />
                <span class="code-file">portfolio.vue</span>
              </div>
              <pre class="code-body"><code><span class="k">const</span> dev = {
  <span class="p">stack</span>: [<span class="s">'Vue'</span>, <span class="s">'Laravel'</span>, <span class="s">'CI4'</span>],
  <span class="p">focus</span>: <span class="s">'clean, fast UI'</span>,
  <span class="p">status</span>: <span class="s">'building'</span><span class="caret" />
}</code></pre>
            </div>
            <span class="float-badge badge-1">⚡ Fast</span>
            <span class="float-badge badge-2">🎨 Polished UI</span>
            <span class="float-badge badge-3">🔒 Secure</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Tech marquee -->
    <section class="marquee" aria-label="Technologies">
      <div class="marquee-track">
        <span v-for="(tech, i) in [...techs, ...techs]" :key="i" class="marquee-item">
          <span class="marquee-dot" aria-hidden="true" />{{ tech }}
        </span>
      </div>
    </section>

    <!-- Featured Projects -->
    <section class="projects-section">
      <div class="container-lg">
        <div v-reveal class="section-header">
          <span class="eyebrow">Selected work</span>
          <h2 class="section-heading">Featured <span class="gradient-text">Projects</span></h2>
          <p class="section-lead">Showcase of my recent work and accomplishments</p>
        </div>

        <div v-if="featured_projects && featured_projects.length > 0" class="projects-grid">
          <div
            v-for="(project, i) in featured_projects"
            :key="project.id"
            v-reveal="i * 100"
            class="project-item"
          >
            <ProjectCard :project="project" />
          </div>
        </div>
        <div v-else class="empty-state">
          <p>No featured projects available yet.</p>
        </div>

        <div v-reveal class="view-all">
          <Link href="/projects" class="btn-ui btn-ui-primary">
            View All Projects <span class="arrow" aria-hidden="true">→</span>
          </Link>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import ProjectCard from '@/Components/ProjectCard.vue'

defineProps({
  featured_projects: {
    type: Array,
    required: true,
  },
})

// Rotating headline word
const words = ['web applications', 'dashboards', 'CMS platforms', 'integrations']
const wordIndex = ref(0)
const currentWord = computed(() => words[wordIndex.value])

const techs = ['PHP', 'Laravel', 'CodeIgniter', 'Vue.js', 'React', 'JavaScript', 'MySQL', 'AWS', 'WordPress', 'Bootstrap']

let timer = null
onMounted(() => {
  if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) return
  timer = setInterval(() => {
    wordIndex.value = (wordIndex.value + 1) % words.length
  }, 2600)
})
onBeforeUnmount(() => clearInterval(timer))

// Glow that follows the cursor across the hero
const trackHero = (e) => {
  const rect = e.currentTarget.getBoundingClientRect()
  e.currentTarget.style.setProperty('--hx', `${e.clientX - rect.left}px`)
  e.currentTarget.style.setProperty('--hy', `${e.clientY - rect.top}px`)
}
</script>

<style scoped>
/* ---------- Hero ---------- */
.hero {
  position: relative;
  overflow: hidden;
  padding: 110px 0 120px;
  background: #0a0a0a;
  color: #fff;
}

.hero-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.blob {
  position: absolute;
  border-radius: 50%;
  filter: blur(70px);
  opacity: 0.55;
  animation: float-blob 16s ease-in-out infinite alternate;
}

.blob-1 {
  width: 460px;
  height: 460px;
  left: -120px;
  top: -120px;
  background: #ff1493;
}

.blob-2 {
  width: 420px;
  height: 420px;
  right: -100px;
  top: 40px;
  background: #7c3aed;
  animation-delay: -5s;
}

.blob-3 {
  width: 320px;
  height: 320px;
  left: 40%;
  bottom: -180px;
  background: #c2187a;
  animation-delay: -9s;
}

.grid-overlay {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
  background-size: 48px 48px;
  mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
  -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
}

.cursor-glow {
  position: absolute;
  inset: 0;
  background: radial-gradient(420px circle at var(--hx, 50%) var(--hy, 40%), rgba(255, 20, 147, 0.18), transparent 60%);
}

.hero-content {
  position: relative;
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 3rem;
  align-items: center;
}

.hero .eyebrow {
  background: rgba(255, 20, 147, 0.16);
  border: 1px solid rgba(255, 20, 147, 0.35);
}

.hero-title {
  font-size: clamp(2.4rem, 5.2vw, 4.2rem);
  font-weight: 800;
  letter-spacing: -0.03em;
  line-height: 1.05;
  margin: 0.25rem 0 1.25rem;
  color: #fff;
}

.rotator {
  display: block;
  min-height: 1.1em;
}

.rotator .gradient-text {
  display: inline-block;
}

.word-enter-active,
.word-leave-active {
  transition: opacity 0.35s var(--ease-out), transform 0.35s var(--ease-out), filter 0.35s ease;
}

.word-enter-from {
  opacity: 0;
  transform: translateY(18px);
  filter: blur(6px);
}

.word-leave-to {
  opacity: 0;
  transform: translateY(-18px);
  filter: blur(6px);
}

.hero-subtitle {
  max-width: 560px;
  margin-bottom: 2rem;
  color: rgba(255, 255, 255, 0.72);
  font-size: 1.15rem;
  line-height: 1.7;
}

.hero-buttons {
  display: flex;
  flex-wrap: wrap;
  gap: 0.9rem;
}

.hero .btn-ui-ghost {
  background: rgba(255, 255, 255, 0.06);
  border-color: rgba(255, 255, 255, 0.2);
  color: #fff;
}

.hero .btn-ui-ghost:hover {
  border-color: var(--pink);
  color: #fff;
  background: rgba(255, 20, 147, 0.15);
}

/* Staggered entrance for hero pieces */
.hero-in {
  animation: rise-in 0.8s var(--ease-out) both;
  animation-delay: var(--d, 0ms);
}

/* ---------- Hero visual ---------- */
.hero-visual {
  position: relative;
  display: grid;
  place-items: center;
  min-height: 340px;
}

.code-card {
  width: 100%;
  max-width: 420px;
  border-radius: 18px;
  background: rgba(20, 20, 24, 0.75);
  border: 1px solid rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 20, 147, 0.08);
  animation: float-card 7s ease-in-out infinite;
  overflow: hidden;
}

.code-head {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 0.8rem 1rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
}

.dot {
  width: 11px;
  height: 11px;
  border-radius: 50%;
}

.dot.red { background: #ff5f57; }
.dot.yellow { background: #febc2e; }
.dot.green { background: #28c840; }

.code-file {
  margin-left: 0.6rem;
  color: rgba(255, 255, 255, 0.5);
  font-size: 0.8rem;
  font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
}

.code-body {
  margin: 0;
  padding: 1.2rem 1.3rem 1.4rem;
  color: #e6e6e6;
  font-size: 0.92rem;
  line-height: 1.75;
  font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
  white-space: pre;
  overflow: hidden;
  background: transparent;
}

.code-body .k { color: #ff79c6; }
.code-body .p { color: #8be9fd; }
.code-body .s { color: #f1fa8c; }

.caret {
  display: inline-block;
  width: 8px;
  height: 1.05em;
  margin-left: 2px;
  vertical-align: -0.15em;
  background: var(--pink);
  animation: blink 1s steps(1) infinite;
}

.float-badge {
  position: absolute;
  padding: 0.5rem 0.9rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.14);
  backdrop-filter: blur(10px);
  color: #fff;
  font-size: 0.85rem;
  font-weight: 600;
  white-space: nowrap;
  animation: float-card 6s ease-in-out infinite;
}

.badge-1 { top: 6%; left: -2%; animation-delay: -1s; }
.badge-2 { bottom: 10%; left: 4%; animation-delay: -3s; }
.badge-3 { top: 18%; right: -4%; animation-delay: -2s; }

/* ---------- Marquee ---------- */
.marquee {
  overflow: hidden;
  padding: 1.1rem 0;
  background: #111;
  border-top: 1px solid rgba(255, 255, 255, 0.06);
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent);
  -webkit-mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent);
}

.marquee-track {
  display: flex;
  gap: 3rem;
  width: max-content;
  animation: marquee 32s linear infinite;
}

.marquee:hover .marquee-track {
  animation-play-state: paused;
}

.marquee-item {
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  color: rgba(255, 255, 255, 0.65);
  font-weight: 700;
  font-size: 1rem;
  letter-spacing: 0.02em;
  white-space: nowrap;
}

.marquee-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--pink);
}

/* ---------- Featured projects ---------- */
.projects-section {
  padding: 96px 0;
  background: var(--surface-alt);
}

.section-header {
  margin-bottom: 3rem;
  text-align: center;
}

.section-header .section-lead {
  margin: 0.6rem auto 0;
}

.projects-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
  gap: 2rem;
}

.empty-state {
  padding: 3rem;
  border: 2px dashed rgba(255, 20, 147, 0.25);
  border-radius: var(--radius);
  text-align: center;
  color: var(--ink-soft);
}

.view-all {
  margin-top: 3rem;
  text-align: center;
}

/* ---------- Keyframes ---------- */
@keyframes float-blob {
  from { transform: translate3d(0, 0, 0) scale(1); }
  to { transform: translate3d(60px, 40px, 0) scale(1.15); }
}

@keyframes float-card {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-12px); }
}

@keyframes blink {
  50% { opacity: 0; }
}

@keyframes marquee {
  to { transform: translateX(-50%); }
}

/* ---------- Responsive ---------- */
@media (max-width: 992px) {
  .hero-content {
    grid-template-columns: 1fr;
    gap: 3.5rem;
  }

  .hero-visual {
    min-height: 280px;
  }
}

@media (max-width: 768px) {
  .hero {
    padding: 72px 0 80px;
  }

  .projects-section {
    padding: 64px 0;
  }

  .projects-grid {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }

  .badge-3 {
    right: 0;
  }

  .badge-1 {
    left: 0;
  }
}

@media (max-width: 480px) {
  .code-body {
    font-size: 0.8rem;
  }

  .float-badge {
    font-size: 0.75rem;
  }
}

@media (prefers-reduced-motion: reduce) {
  .blob,
  .code-card,
  .float-badge,
  .caret,
  .marquee-track,
  .hero-in {
    animation: none;
  }
}
</style>
