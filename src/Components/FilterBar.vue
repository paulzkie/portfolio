<template>
  <div class="filter-bar">
    <!-- Search -->
    <div class="search-wrap" :class="{ 'has-value': modelValue.q }">
      <svg class="search-icon" viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="11" cy="11" r="7" />
        <path d="m20 20-3.5-3.5" />
      </svg>
      <input
        :value="modelValue.q"
        type="search"
        class="search-input"
        placeholder="Search projects, tech, features..."
        aria-label="Search projects"
        @input="update({ q: $event.target.value })"
      >
      <Transition name="pop">
        <button
          v-if="modelValue.q"
          type="button"
          class="clear-btn"
          aria-label="Clear search"
          @click="update({ q: '' })"
        >
          ×
        </button>
      </Transition>
    </div>

    <!-- Category: segmented control with a sliding indicator -->
    <div ref="segmentEl" class="segmented" role="tablist" aria-label="Category">
      <span class="segment-indicator" :style="indicatorStyle" aria-hidden="true" />
      <button
        v-for="cat in categories"
        :key="cat.value"
        :ref="el => (segmentButtons[cat.value] = el)"
        type="button"
        role="tab"
        class="segment"
        :class="{ active: modelValue.category === cat.value }"
        :aria-selected="modelValue.category === cat.value"
        @click="update({ category: cat.value })"
      >
        {{ cat.label }}
        <span class="count">{{ cat.count }}</span>
      </button>
    </div>

    <!-- Technology chips -->
    <div class="chips" role="group" aria-label="Technology">
      <button
        type="button"
        class="chip"
        :class="{ active: !modelValue.tech }"
        @click="update({ tech: '' })"
      >
        All tech
      </button>
      <button
        v-for="tech in technologies"
        :key="tech.name"
        type="button"
        class="chip"
        :class="{ active: isActiveTech(tech.name) }"
        @click="update({ tech: isActiveTech(tech.name) ? '' : tech.name })"
      >
        {{ tech.name }}
        <span class="count">{{ tech.count }}</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue'

const props = defineProps({
  // { q, category, tech }
  modelValue: { type: Object, required: true },
  // [{ value, label, count }]
  categories: { type: Array, required: true },
  // [{ name, count }]
  technologies: { type: Array, required: true },
})

const emit = defineEmits(['update:modelValue'])

const update = (patch) => emit('update:modelValue', { ...props.modelValue, ...patch })

const isActiveTech = (name) => props.modelValue.tech.toLowerCase() === name.toLowerCase()

// Sliding indicator for the active category segment
const segmentEl = ref(null)
const segmentButtons = reactive({})
const indicator = reactive({ left: 0, width: 0, ready: false, animate: false })

const measure = () => {
  const btn = segmentButtons[props.modelValue.category]
  if (!btn || !segmentEl.value) return
  indicator.left = btn.offsetLeft
  indicator.width = btn.offsetWidth
  indicator.ready = true
}

const indicatorStyle = computed(() => ({
  transform: `translateX(${indicator.left}px)`,
  width: `${indicator.width}px`,
  opacity: indicator.ready ? 1 : 0,
  // No slide on first paint; only animate changes after that
  transition: indicator.animate ? undefined : 'none',
}))

watch(() => [props.modelValue.category, props.categories], () => nextTick(measure), { deep: true })

let resizeObserver = null
onMounted(() => {
  nextTick(() => {
    measure()
    requestAnimationFrame(() => requestAnimationFrame(() => { indicator.animate = true }))
  })
  if (window.ResizeObserver && segmentEl.value) {
    resizeObserver = new ResizeObserver(measure)
    resizeObserver.observe(segmentEl.value)
  }
})
onBeforeUnmount(() => resizeObserver?.disconnect())
</script>

<style scoped>
.filter-bar {
  display: grid;
  gap: 1rem;
  margin-bottom: 2rem;
  padding: 1.25rem;
  background: rgba(255, 255, 255, 0.75);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(0, 0, 0, 0.06);
  border-radius: 20px;
  box-shadow: 0 10px 30px -12px rgba(0, 0, 0, 0.12);
  animation: rise 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
}

/* Instant feedback: override the global "transition: all 0.3s" on inputs/buttons */
.filter-bar :is(input, button) {
  transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
}

/* ---------- Search ---------- */
.search-wrap {
  position: relative;
}

.search-icon {
  position: absolute;
  left: 1rem;
  top: 50%;
  width: 18px;
  height: 18px;
  transform: translateY(-50%);
  fill: none;
  stroke: #9a9a9a;
  stroke-width: 2.2;
  stroke-linecap: round;
  pointer-events: none;
  transition: stroke 0.15s ease;
}

.search-wrap:focus-within .search-icon,
.search-wrap.has-value .search-icon {
  stroke: #ff1493;
}

.search-input {
  width: 100%;
  padding: 0.85rem 2.75rem;
  font: inherit;
  font-size: 1rem;
  color: #111;
  background: #f5f5f7;
  border: 2px solid transparent;
  border-radius: 14px;
}

.search-input::-webkit-search-cancel-button {
  display: none;
}

.search-input:focus {
  outline: none;
  background: #fff;
  border-color: #ff1493;
  box-shadow: 0 0 0 4px rgba(255, 20, 147, 0.12);
}

.clear-btn {
  position: absolute;
  right: 0.6rem;
  top: 50%;
  width: 28px;
  height: 28px;
  min-width: 0;
  min-height: 0;
  margin-top: -14px;
  border: none;
  border-radius: 50%;
  background: #e8e8ec;
  color: #444;
  font-size: 1.1rem;
  line-height: 1;
  cursor: pointer;
}

.clear-btn:hover {
  background: #ff1493;
  color: #fff;
}

/* ---------- Segmented category control ---------- */
.segmented {
  position: relative;
  display: inline-flex;
  justify-self: start;
  max-width: 100%;
  padding: 4px;
  background: #f0f0f3;
  border-radius: 14px;
  overflow-x: auto;
  scrollbar-width: none;
}

.segmented::-webkit-scrollbar {
  display: none;
}

.segment-indicator {
  position: absolute;
  top: 4px;
  bottom: 4px;
  left: 0;
  border-radius: 10px;
  background: linear-gradient(135deg, #ff1493 0%, #c2187a 100%);
  box-shadow: 0 6px 16px -4px rgba(255, 20, 147, 0.55);
  transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), width 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
  will-change: transform, width;
}

.segment {
  position: relative;
  z-index: 1;
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.55rem 1.1rem;
  min-height: 0;
  border: none;
  background: transparent;
  color: #555;
  font-weight: 600;
  font-size: 0.95rem;
  white-space: nowrap;
  border-radius: 10px;
  cursor: pointer;
}

.segment:hover:not(.active) {
  color: #111;
}

.segment.active {
  color: #fff;
}

.segment:active,
.chip:active {
  transform: scale(0.96);
}

.count {
  display: inline-grid;
  place-items: center;
  min-width: 1.5rem;
  height: 1.5rem;
  padding: 0 0.4rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
  background: rgba(0, 0, 0, 0.07);
  color: inherit;
}

.segment.active .count,
.chip.active .count {
  background: rgba(255, 255, 255, 0.25);
}

/* ---------- Tech chips ---------- */
.chips {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.chip {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.4rem 0.85rem;
  min-height: 0;
  border: 1.5px solid #e3e3e8;
  border-radius: 999px;
  background: #fff;
  color: #333;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
}

.chip:hover:not(.active) {
  border-color: #ff1493;
  color: #ff1493;
  transform: translateY(-1px);
}

.chip.active {
  background: #111;
  border-color: #111;
  color: #fff;
}

.chip .count {
  min-width: 1.25rem;
  height: 1.25rem;
  font-size: 0.7rem;
}

/* ---------- Transitions ---------- */
.pop-enter-active,
.pop-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}

.pop-enter-from,
.pop-leave-to {
  opacity: 0;
  transform: scale(0.6);
}

@keyframes rise {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: none;
  }
}

@media (max-width: 768px) {
  .filter-bar {
    padding: 1rem;
    border-radius: 16px;
  }

  .chips {
    flex-wrap: nowrap;
    overflow-x: auto;
    padding-bottom: 2px;
    scrollbar-width: none;
  }

  .chips::-webkit-scrollbar {
    display: none;
  }

  .chip {
    flex-shrink: 0;
  }
}

@media (prefers-reduced-motion: reduce) {
  .filter-bar,
  .segment-indicator,
  .filter-bar :is(input, button) {
    animation: none;
    transition: none;
  }
}
</style>
