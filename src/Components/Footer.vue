<template>
  <footer class="footer">
    <div class="footer-glow" aria-hidden="true" />
    <div class="container-lg">
      <div v-reveal class="footer-cta">
        <div>
          <h3 class="cta-title">Have a project in mind?</h3>
          <p class="cta-text">Let's build something great together.</p>
        </div>
        <Link href="/contact" class="btn-ui btn-ui-primary">
          Start a conversation <span class="arrow" aria-hidden="true">→</span>
        </Link>
      </div>

      <div class="footer-content">
        <div class="footer-section">
          <h4 class="footer-title">
            <span class="brand-dot" aria-hidden="true" /> Portfolio
          </h4>
          <p class="footer-text">A modern portfolio built with CodeIgniter 4 and Vue 3. Showcasing my work and expertise in full-stack development.</p>
        </div>
        <div class="footer-section">
          <h4 class="footer-title">Quick Links</h4>
          <ul class="footer-links">
            <li><Link href="/">Home</Link></li>
            <li><Link href="/projects">Projects</Link></li>
            <li><Link href="/about">About</Link></li>
            <li><Link href="/contact">Contact</Link></li>
          </ul>
        </div>
        <div class="footer-section">
          <h4 class="footer-title">Connect</h4>
          <div class="social-links">
            <a href="#" class="social-link" title="GitHub">GitHub</a>
            <a href="#" class="social-link" title="LinkedIn">LinkedIn</a>
            <a href="#" class="social-link" title="Twitter">Twitter</a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; {{ year }} Portfolio. All rights reserved.</p>
        <button type="button" class="to-top" aria-label="Back to top" @click="scrollTop">↑</button>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

const year = new Date().getFullYear()
const scrollTop = () => window.scrollTo({ top: 0, behavior: 'smooth' })
</script>

<style scoped>
.footer {
  position: relative;
  overflow: hidden;
  background: #0a0a0a;
  color: rgba(255, 255, 255, 0.7);
  padding: 4rem 0 2rem;
}

.footer-glow {
  position: absolute;
  left: 50%;
  top: -220px;
  width: 900px;
  height: 440px;
  margin-left: -450px;
  background: radial-gradient(closest-side, rgba(255, 20, 147, 0.22), transparent);
  pointer-events: none;
}

.container-lg {
  position: relative;
}

/* ---------- CTA band ---------- */
.footer-cta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
  flex-wrap: wrap;
  margin-bottom: 3.5rem;
  padding: 2rem 2.25rem;
  border-radius: var(--radius);
  background: linear-gradient(135deg, rgba(255, 20, 147, 0.14), rgba(124, 58, 237, 0.1));
  border: 1px solid rgba(255, 20, 147, 0.25);
}

.cta-title {
  margin: 0 0 0.25rem;
  color: #fff;
  font-size: clamp(1.4rem, 2.4vw, 1.9rem);
  font-weight: 800;
  letter-spacing: -0.02em;
}

.cta-text {
  margin: 0;
  color: rgba(255, 255, 255, 0.7);
}

/* ---------- Columns ---------- */
.footer-content {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;
  gap: 2.5rem;
  margin-bottom: 2.5rem;
}

.footer-title {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 1rem;
  color: #fff;
  font-size: 1rem;
  font-weight: 700;
}

.brand-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--pink);
}

.footer-text {
  max-width: 380px;
  font-size: 0.95rem;
  line-height: 1.7;
}

.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 0.6rem;
}

.footer-links a {
  position: relative;
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
}

.footer-links a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 100%;
  height: 1px;
  background: var(--pink);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s var(--ease-out);
}

.footer-links a:hover {
  color: #fff;
}

.footer-links a:hover::after {
  transform: scaleX(1);
}

.social-links {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.social-link {
  padding: 0.45rem 0.9rem;
  border-radius: 999px;
  border: 1px solid rgba(255, 255, 255, 0.15);
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  transition: transform 0.2s var(--ease-out), background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.social-link:hover {
  background: var(--pink);
  border-color: var(--pink);
  color: #fff;
  transform: translateY(-2px);
}

/* ---------- Bottom ---------- */
.footer-bottom {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding-top: 1.5rem;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  font-size: 0.85rem;
}

.footer-bottom p {
  margin: 0;
}

.to-top {
  width: 40px;
  height: 40px;
  min-width: 0;
  min-height: 0;
  border-radius: 50%;
  border: 1px solid rgba(255, 255, 255, 0.15);
  background: transparent;
  color: #fff;
  font-size: 1rem;
  cursor: pointer;
  transition: transform 0.2s var(--ease-out), background-color 0.15s ease, border-color 0.15s ease;
}

.to-top:hover {
  background: var(--pink);
  border-color: var(--pink);
  transform: translateY(-3px);
}

@media (max-width: 768px) {
  .footer {
    padding: 3rem 0 1.5rem;
  }

  .footer-cta {
    padding: 1.5rem;
  }

  .footer-content {
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
  }

  .footer-content .footer-section:first-child {
    grid-column: 1 / -1;
  }
}
</style>
