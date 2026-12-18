<template>
  <nav class="navbar-modern" :class="{ scrolled, 'menu-open': isMenuOpen }">
    <div class="container-lg">
      <div class="navbar-content">
        <Link href="/" class="navbar-brand" @click="isMenuOpen = false">
          <span class="brand-dot" aria-hidden="true" />
          <span class="logo">Portfolio</span>
        </Link>

        <button
          type="button"
          class="navbar-toggle"
          :class="{ open: isMenuOpen }"
          :aria-expanded="isMenuOpen"
          aria-label="Toggle menu"
          @click="isMenuOpen = !isMenuOpen"
        >
          <span /><span /><span />
        </button>

        <div ref="menuEl" class="navbar-menu" :class="{ active: isMenuOpen }">
          <span class="nav-pill" :style="pillStyle" aria-hidden="true" />
          <Link
            v-for="link in links"
            :key="link.href"
            :ref="el => (linkEls[link.href] = el?.$el ?? el)"
            :href="link.href"
            class="nav-link"
            :class="{ active: isActive(link.href) }"
            @click="isMenuOpen = false"
          >
            {{ link.label }}
          </Link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const links = [
  { href: '/', label: 'Home' },
  { href: '/projects', label: 'Projects' },
  { href: '/about', label: 'About' },
  { href: '/contact', label: 'Contact' },
]

const page = usePage()
const isMenuOpen = ref(false)
const scrolled = ref(false)

const currentPath = computed(() => {
  try {
    return new URL(page.url, window.location.origin).pathname
  } catch {
    return window.location.pathname
  }
})

const isActive = (href) =>
  href === '/' ? currentPath.value === '/' : currentPath.value === href || currentPath.value.startsWith(`${href}/`)

// Sliding pill behind the active link (desktop)
const menuEl = ref(null)
const linkEls = reactive({})
const pill = reactive({ left: 0, width: 0, visible: false, animate: false })

const measurePill = () => {
  const active = links.find(l => isActive(l.href))
  const el = active && linkEls[active.href]
  if (!el || !el.offsetWidth) {
    pill.visible = false
    return
  }
  pill.left = el.offsetLeft
  pill.width = el.offsetWidth
  pill.visible = true
}

const pillStyle = computed(() => ({
  transform: `translateX(${pill.left}px)`,
  width: `${pill.width}px`,
  opacity: pill.visible ? 1 : 0,
  transition: pill.animate ? undefined : 'none',
}))

const onScroll = () => {
  scrolled.value = window.scrollY > 12
}

watch(currentPath, () => nextTick(measurePill))
watch(isMenuOpen, (open) => {
  document.body.style.overflow = open && window.innerWidth <= 768 ? 'hidden' : ''
})

let resizeObserver = null
onMounted(() => {
  onScroll()
  window.addEventListener('scroll', onScroll, { passive: true })
  nextTick(() => {
    measurePill()
    requestAnimationFrame(() => requestAnimationFrame(() => { pill.animate = true }))
  })
  if (window.ResizeObserver && menuEl.value) {
    resizeObserver = new ResizeObserver(measurePill)
    resizeObserver.observe(menuEl.value)
  }
})

onBeforeUnmount(() => {
  window.removeEventListener('scroll', onScroll)
  resizeObserver?.disconnect()
  document.body.style.overflow = ''
})
</script>

<style scoped>
.navbar-modern {
  position: sticky;
  top: 0;
  z-index: 1000;
  background: rgba(10, 10, 10, 0.82);
  backdrop-filter: saturate(180%) blur(14px);
  -webkit-backdrop-filter: saturate(180%) blur(14px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

/* Thin animated brand line under the bar */
.navbar-modern::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: -1px;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--pink), var(--violet), transparent);
  background-size: 200% 100%;
  opacity: 0.6;
  animation: gradient-shine 8s linear infinite;
}

.navbar-modern.scrolled {
  background: rgba(10, 10, 10, 0.92);
  box-shadow: 0 10px 30px -12px rgba(0, 0, 0, 0.5);
}

.navbar-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 0;
  transition: padding 0.3s var(--ease-out);
}

.scrolled .navbar-content {
  padding: 0.6rem 0;
}

/* ---------- Brand ---------- */
.navbar-brand {
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
  text-decoration: none;
  font-size: 1.45rem;
  font-weight: 800;
  letter-spacing: -0.02em;
}

.brand-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: var(--pink);
  box-shadow: 0 0 0 0 rgba(255, 20, 147, 0.6);
  animation: pulse 2.4s ease-out infinite;
}

.logo {
  background: linear-gradient(135deg, #ff1493 0%, #ffffff 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* ---------- Links ---------- */
.navbar-menu {
  position: relative;
  display: flex;
  align-items: center;
  gap: 0.25rem;
}

.nav-pill {
  position: absolute;
  top: 50%;
  left: 0;
  height: 38px;
  margin-top: -19px;
  border-radius: 999px;
  background: rgba(255, 20, 147, 0.16);
  border: 1px solid rgba(255, 20, 147, 0.35);
  transition: transform 0.4s var(--ease-out), width 0.4s var(--ease-out), opacity 0.2s ease;
  pointer-events: none;
}

.nav-link {
  position: relative;
  z-index: 1;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  color: rgba(255, 255, 255, 0.75);
  font-weight: 600;
  font-size: 0.95rem;
  text-decoration: none;
}

.nav-link:hover {
  color: #fff;
}

.nav-link.active {
  color: #fff;
}

/* ---------- Hamburger ---------- */
.navbar-toggle {
  display: none;
  position: relative;
  width: 44px;
  height: 44px;
  border: none;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.06);
  cursor: pointer;
}

.navbar-toggle span {
  position: absolute;
  left: 12px;
  width: 20px;
  height: 2px;
  border-radius: 2px;
  background: #fff;
  transition: transform 0.3s var(--ease-out), opacity 0.2s ease, top 0.3s var(--ease-out);
}

.navbar-toggle span:nth-child(1) { top: 15px; }
.navbar-toggle span:nth-child(2) { top: 21px; }
.navbar-toggle span:nth-child(3) { top: 27px; }

.navbar-toggle.open span:nth-child(1) { top: 21px; transform: rotate(45deg); }
.navbar-toggle.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
.navbar-toggle.open span:nth-child(3) { top: 21px; transform: rotate(-45deg); }

@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(255, 20, 147, 0.6); }
  70% { box-shadow: 0 0 0 10px rgba(255, 20, 147, 0); }
  100% { box-shadow: 0 0 0 0 rgba(255, 20, 147, 0); }
}

/* ---------- Mobile ---------- */
@media (max-width: 768px) {
  .navbar-toggle {
    display: block;
  }

  .navbar-menu {
    position: fixed;
    /* nav has backdrop-filter, so it is the containing block for this fixed menu */
    top: 100%;
    left: 0;
    right: 0;
    flex-direction: column;
    align-items: stretch;
    gap: 0.35rem;
    padding: 1rem 16px 1.5rem;
    background: rgba(10, 10, 10, 0.97);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(255, 20, 147, 0.25);
    opacity: 0;
    transform: translateY(-12px);
    pointer-events: none;
    transition: opacity 0.25s ease, transform 0.3s var(--ease-out);
  }

  .navbar-menu.active {
    opacity: 1;
    transform: none;
    pointer-events: auto;
  }

  .nav-pill {
    display: none;
  }

  .nav-link {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    font-size: 1.05rem;
    opacity: 0;
    transform: translateY(-6px);
    transition: opacity 0.25s ease, transform 0.3s var(--ease-out), background-color 0.15s ease, color 0.15s ease;
  }

  .navbar-menu.active .nav-link {
    opacity: 1;
    transform: none;
  }

  .navbar-menu.active .nav-link:nth-child(2) { transition-delay: 0.03s; }
  .navbar-menu.active .nav-link:nth-child(3) { transition-delay: 0.06s; }
  .navbar-menu.active .nav-link:nth-child(4) { transition-delay: 0.09s; }
  .navbar-menu.active .nav-link:nth-child(5) { transition-delay: 0.12s; }

  .nav-link.active {
    background: rgba(255, 20, 147, 0.16);
  }
}

@media (prefers-reduced-motion: reduce) {
  .navbar-modern::after,
  .brand-dot {
    animation: none;
  }

  .nav-pill,
  .navbar-menu,
  .nav-link,
  .navbar-content {
    transition: none;
  }
}
</style>
