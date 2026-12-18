<template>
  <div class="skill-group">
    <h3 class="group-title">
      <span class="group-icon" aria-hidden="true">{{ icon }}</span>
      <span>{{ category }}</span>
      <span class="group-count">{{ skills.length }}</span>
    </h3>
    <ul class="chips">
      <li
        v-for="(skill, i) in skills"
        :key="skill.id"
        class="chip"
        :style="{ '--i': i }"
      >
        {{ skill.name }}
      </li>
    </ul>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  category: {
    type: String,
    required: true,
  },
  skills: {
    type: Array,
    required: true,
  },
})

const ICONS = [
  ['ai', '🤖'],
  ['automation', '🤖'],
  ['back', '⚙️'],
  ['front', '🎨'],
  ['desktop', '💻'],
  ['pwa', '💻'],
  ['data', '🗄️'],
  ['integration', '🔌'],
  ['payment', '🔌'],
  ['security', '🔒'],
  ['auth', '🔒'],
  ['test', '🧪'],
  ['quality', '🧪'],
  ['seo', '📈'],
  ['cloud', '☁️'],
  ['devops', '☁️'],
  ['tool', '🛠️'],
  ['mobile', '📱'],
]

const icon = computed(() => {
  const c = props.category.toLowerCase()
  return ICONS.find(([key]) => c.split(/[^a-z]+/).some(word => word.startsWith(key)))?.[1] ?? '✨'
})
</script>

<style scoped>
.skill-group {
  padding: 1.5rem;
  border-radius: var(--radius);
  background: #fff;
  border: 1px solid var(--line);
  box-shadow: var(--shadow-sm);
  transition: transform 0.3s var(--ease-out), box-shadow 0.3s ease, border-color 0.3s ease;
}

.skill-group:hover {
  transform: translateY(-4px);
  border-color: rgba(255, 20, 147, 0.35);
  box-shadow: var(--shadow-pink);
}

.group-title {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  margin-bottom: 1rem;
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--ink);
}

.group-icon {
  display: grid;
  place-items: center;
  flex-shrink: 0;
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: rgba(255, 20, 147, 0.1);
  font-size: 1.05rem;
  transition: transform 0.3s var(--ease-out);
}

.skill-group:hover .group-icon {
  transform: rotate(-8deg) scale(1.08);
}

.group-count {
  margin-left: auto;
  padding: 0.1rem 0.55rem;
  border-radius: 999px;
  background: #f0f0f3;
  color: var(--ink-soft);
  font-size: 0.75rem;
  font-weight: 700;
}

.chips {
  display: flex;
  flex-wrap: wrap;
  gap: 0.45rem;
  margin: 0;
  padding: 0;
  list-style: none;
}

.chip {
  padding: 0.35rem 0.75rem;
  border-radius: 999px;
  background: #f5f5f7;
  border: 1px solid transparent;
  color: var(--ink);
  font-size: 0.85rem;
  font-weight: 600;
  line-height: 1.35;
  cursor: default;
  transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.2s var(--ease-out);
}

.chip:hover {
  background: rgba(255, 20, 147, 0.08);
  border-color: rgba(255, 20, 147, 0.35);
  color: var(--pink);
  transform: translateY(-2px);
}

/* Chips pop in one after another once the card scrolls into view */
.is-visible .chip {
  animation: chip-in 0.4s var(--ease-out) both;
  animation-delay: calc(0.15s + var(--i) * 25ms);
}

@keyframes chip-in {
  from { opacity: 0; transform: translateY(6px) scale(0.96); }
  to { opacity: 1; transform: none; }
}

@media (prefers-reduced-motion: reduce) {
  .skill-group,
  .group-icon,
  .chip {
    transition: none;
  }

  .is-visible .chip {
    animation: none;
  }
}
</style>
