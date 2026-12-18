<template>
  <AppLayout>
    <section class="contact-section">
      <div class="page-glow" aria-hidden="true" />
      <div class="container-lg">
        <header class="contact-header">
          <span class="eyebrow">Contact</span>
          <h1 class="page-title">Get In <span class="gradient-text">Touch</span></h1>
          <p class="page-subtitle">Have a question or want to work together? I'd love to hear from you!</p>
        </header>

        <div class="contact-grid">
          <!-- Info panel -->
          <aside v-reveal class="info-panel">
            <div class="info-orb" aria-hidden="true" />
            <h2 class="info-title">Let's build something great</h2>
            <p class="info-text">A few details help me reply with something useful:</p>
            <ul class="info-list">
              <li v-for="(item, i) in tips" :key="item.title" :style="{ '--i': i }">
                <span class="info-icon" aria-hidden="true">{{ item.icon }}</span>
                <span>
                  <strong>{{ item.title }}</strong>
                  <small>{{ item.text }}</small>
                </span>
              </li>
            </ul>
          </aside>

          <!-- Form -->
          <div v-reveal="100" class="contact-form-wrapper">
            <Transition name="toast">
              <div v-if="success" class="success-alert" role="status">
                <span class="success-check" aria-hidden="true">✓</span>
                <span>Your message has been sent successfully!</span>
                <button type="button" class="close-btn" aria-label="Dismiss" @click="success = false">×</button>
              </div>
            </Transition>

            <form class="contact-form" @submit.prevent="submitForm">
              <div class="form-row">
                <div class="field" :class="{ error: form.errors.name }">
                  <input id="name" v-model="form.name" type="text" class="field-input" placeholder=" " autocomplete="name" required>
                  <label for="name" class="field-label">Name</label>
                  <Transition name="err">
                    <div v-if="form.errors.name" class="form-error">{{ form.errors.name }}</div>
                  </Transition>
                </div>

                <div class="field" :class="{ error: form.errors.email }">
                  <input id="email" v-model="form.email" type="email" class="field-input" placeholder=" " autocomplete="email" required>
                  <label for="email" class="field-label">Email</label>
                  <Transition name="err">
                    <div v-if="form.errors.email" class="form-error">{{ form.errors.email }}</div>
                  </Transition>
                </div>
              </div>

              <div class="field" :class="{ error: form.errors.subject }">
                <input id="subject" v-model="form.subject" type="text" class="field-input" placeholder=" " required>
                <label for="subject" class="field-label">Subject</label>
                <Transition name="err">
                  <div v-if="form.errors.subject" class="form-error">{{ form.errors.subject }}</div>
                </Transition>
              </div>

              <div class="field" :class="{ error: form.errors.message }">
                <textarea id="message" v-model="form.message" class="field-input field-textarea" rows="6" placeholder=" " required />
                <label for="message" class="field-label">Message</label>
                <span class="char-count">{{ form.message.length }}</span>
                <Transition name="err">
                  <div v-if="form.errors.message" class="form-error">{{ form.errors.message }}</div>
                </Transition>
              </div>

              <button type="submit" class="btn-ui btn-ui-primary submit-btn" :disabled="processing">
                <span v-if="processing" class="spinner" aria-hidden="true" />
                {{ processing ? 'Sending...' : 'Send Message' }}
                <span v-if="!processing" class="arrow" aria-hidden="true">→</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const tips = [
  { icon: '🎯', title: 'Your goal', text: 'What you want to build or fix' },
  { icon: '🗓️', title: 'Timeline', text: 'When you would like it ready' },
  { icon: '🧩', title: 'Current setup', text: 'Existing site, stack or designs' },
]

const success = ref(false)

const form = useForm({
  name: '',
  email: '',
  subject: '',
  message: '',
})

const processing = ref(false)

const submitForm = async () => {
  processing.value = true

  form.post('/contact', {
    onSuccess: () => {
      form.reset()
      success.value = true
      setTimeout(() => {
        success.value = false
      }, 5000)
    },
    onFinish: () => {
      processing.value = false
    },
  })
}
</script>

<style scoped>
.contact-section {
  position: relative;
  overflow: hidden;
  padding: 64px 0 96px;
  background: var(--surface-alt);
}

.container-lg {
  position: relative;
}

/* ---------- Header ---------- */
.contact-header {
  margin-bottom: 2.5rem;
  animation: rise-in 0.6s var(--ease-out) both;
}

.page-title {
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 800;
  letter-spacing: -0.02em;
  line-height: 1.1;
  color: var(--ink);
  margin-bottom: 0.6rem;
}

.page-subtitle {
  color: var(--ink-soft);
  font-size: 1.05rem;
  max-width: 560px;
}

.contact-grid {
  display: grid;
  grid-template-columns: 0.85fr 1.15fr;
  gap: 1.75rem;
  align-items: stretch;
}

/* ---------- Info panel ---------- */
.info-panel {
  position: relative;
  overflow: hidden;
  padding: 2.25rem;
  border-radius: var(--radius);
  background: #0a0a0a;
  color: #fff;
  box-shadow: 0 30px 60px -30px rgba(0, 0, 0, 0.5);
}

.info-orb {
  position: absolute;
  right: -120px;
  bottom: -120px;
  width: 320px;
  height: 320px;
  border-radius: 50%;
  background: radial-gradient(circle at 30% 30%, #ff1493, #7c3aed 70%);
  filter: blur(30px);
  opacity: 0.55;
  animation: orb 10s ease-in-out infinite alternate;
}

.info-title {
  position: relative;
  font-size: 1.6rem;
  font-weight: 800;
  letter-spacing: -0.02em;
  margin-bottom: 0.6rem;
}

.info-text {
  position: relative;
  color: rgba(255, 255, 255, 0.7);
  margin-bottom: 1.5rem;
}

.info-list {
  position: relative;
  display: grid;
  gap: 0.9rem;
  margin: 0;
  padding: 0;
  list-style: none;
}

.info-list li {
  display: flex;
  align-items: center;
  gap: 0.9rem;
  padding: 0.9rem 1rem;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.08);
  transition: transform 0.25s var(--ease-out), background-color 0.2s ease, border-color 0.2s ease;
}

.is-visible .info-list li {
  animation: rise-in 0.6s var(--ease-out) both;
  animation-delay: calc(0.2s + var(--i) * 0.1s);
}

.info-list li:hover {
  transform: translateX(4px);
  background: rgba(255, 20, 147, 0.14);
  border-color: rgba(255, 20, 147, 0.35);
}

.info-icon {
  display: grid;
  place-items: center;
  flex-shrink: 0;
  width: 40px;
  height: 40px;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.08);
  font-size: 1.15rem;
}

.info-list strong {
  display: block;
  font-size: 0.98rem;
}

.info-list small {
  color: rgba(255, 255, 255, 0.6);
  font-size: 0.85rem;
}

/* ---------- Form ---------- */
.contact-form-wrapper {
  padding: 2.25rem;
  border-radius: var(--radius);
  background: #fff;
  border: 1px solid var(--line);
  box-shadow: var(--shadow-sm);
}

.contact-form {
  display: grid;
  gap: 1.25rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}

.field {
  position: relative;
}

.field-input {
  width: 100%;
  padding: 1.4rem 1rem 0.6rem;
  font: inherit;
  font-size: 1rem;
  color: var(--ink);
  background: #f5f5f7;
  border: 2px solid transparent;
  border-radius: 14px;
  resize: vertical;
}

.field-textarea {
  min-height: 160px;
  padding-top: 1.7rem;
}

.field-input:hover {
  background: #f0f0f3;
}

.field-input:focus {
  outline: none;
  background: #fff;
  border-color: var(--pink);
  box-shadow: 0 0 0 4px rgba(255, 20, 147, 0.12);
}

/* Floating label */
.field-label {
  position: absolute;
  left: 1.1rem;
  top: 1rem;
  color: var(--muted);
  font-size: 1rem;
  pointer-events: none;
  transform-origin: left top;
  transition: transform 0.2s var(--ease-out), color 0.15s ease;
}

.field-input:focus + .field-label,
.field-input:not(:placeholder-shown) + .field-label {
  transform: translateY(-0.55rem) scale(0.78);
  color: var(--pink);
  font-weight: 600;
}

.field-input:not(:focus):not(:placeholder-shown) + .field-label {
  color: var(--ink-soft);
}

.field.error .field-input {
  border-color: #e5484d;
  background: #fff5f5;
}

.field.error .field-label {
  color: #e5484d;
}

.form-error {
  margin-top: 0.4rem;
  padding-left: 0.25rem;
  color: #e5484d;
  font-size: 0.85rem;
  font-weight: 600;
}

.char-count {
  position: absolute;
  right: 1rem;
  bottom: 0.7rem;
  color: var(--muted);
  font-size: 0.75rem;
  pointer-events: none;
}

.field.error .char-count {
  bottom: 2.3rem;
}

.submit-btn {
  width: 100%;
  padding: 1rem 1.5rem;
  font-size: 1.05rem;
  border: none;
}

.submit-btn:disabled {
  opacity: 0.8;
  cursor: progress;
  transform: none;
}

.spinner {
  width: 18px;
  height: 18px;
  border: 2.5px solid rgba(255, 255, 255, 0.35);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

/* ---------- Success toast ---------- */
.success-alert {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 1.5rem;
  padding: 0.9rem 1rem;
  border-radius: 14px;
  background: linear-gradient(135deg, #ecfdf3, #f0fdf8);
  border: 1px solid #a7f3c8;
  color: #0f7a43;
  font-weight: 600;
}

.success-check {
  display: grid;
  place-items: center;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: #16a34a;
  color: #fff;
  font-size: 0.9rem;
  animation: pop 0.45s var(--ease-out) both;
}

.close-btn {
  margin-left: auto;
  width: 30px;
  height: 30px;
  min-width: 0;
  min-height: 0;
  border: none;
  border-radius: 50%;
  background: transparent;
  color: inherit;
  font-size: 1.3rem;
  line-height: 1;
  cursor: pointer;
}

.close-btn:hover {
  background: rgba(22, 163, 74, 0.12);
}

/* ---------- Transitions ---------- */
.toast-enter-active,
.toast-leave-active {
  transition: opacity 0.3s ease, transform 0.35s var(--ease-out);
}

.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateY(-10px) scale(0.98);
}

.err-enter-active,
.err-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.err-enter-from,
.err-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

@keyframes pop {
  from { transform: scale(0); }
  60% { transform: scale(1.15); }
  to { transform: scale(1); }
}

@keyframes orb {
  from { transform: translate(0, 0) scale(1); }
  to { transform: translate(-40px, -30px) scale(1.1); }
}

@media (max-width: 900px) {
  .contact-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .contact-section {
    padding: 40px 0 64px;
  }

  .info-panel,
  .contact-form-wrapper {
    padding: 1.5rem;
  }

  .form-row {
    grid-template-columns: 1fr;
  }
}

@media (prefers-reduced-motion: reduce) {
  .contact-header,
  .info-orb,
  .is-visible .info-list li,
  .success-check {
    animation: none;
  }

  .field-label,
  .info-list li {
    transition: none;
  }
}
</style>
