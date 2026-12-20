@extends('layouts.admin')

@section('title', __('Profile'))

@section('content')
<style>
.profile-page {
  /* Follows the system theme color (Settings → System Colors) */
  --accent: var(--admin-primary);
  --accent-soft: color-mix(in srgb, var(--admin-primary) 8%, transparent);
  --accent-light: color-mix(in srgb, var(--admin-primary) 6%, var(--admin-surface));
  --bg: #f8fff9;
  --radius: 16px;
  --shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
  max-width: 1100px;
  margin: 0 auto;
}

[data-theme="dark"] .profile-page {
  --accent-soft: color-mix(in srgb, var(--admin-primary) 12%, transparent);
  --bg: #0f172a;
  --shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
}

.cover-banner {
  position: relative;
  height: 200px;
  border-radius: var(--radius) var(--radius) 0 0;
  overflow: hidden;
  background: linear-gradient(135deg, color-mix(in srgb, var(--admin-primary) 30%, #fff) 0%, color-mix(in srgb, var(--admin-primary) 50%, #fff) 50%, color-mix(in srgb, var(--admin-primary) 75%, #fff) 100%);
}

[data-theme="dark"] .cover-banner {
  background: linear-gradient(135deg, color-mix(in srgb, var(--theme) 22%, #0f172a) 0%, color-mix(in srgb, var(--theme) 45%, #0f172a) 55%, color-mix(in srgb, var(--theme) 70%, #0f172a) 100%);
}

.profile-bar {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: var(--admin-surface);
  padding: 0 32px 20px;
  border-radius: 0 0 var(--radius) var(--radius);
  box-shadow: var(--shadow);
}

.profile-bar__avatar {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: -48px;
  flex: 1;
}

.avatar-frame {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 4px solid var(--admin-surface);
  overflow: hidden;
  position: relative;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.avatar-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.avatar-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--accent), var(--admin-primary-dark));
  color: #fff;
  font-size: 2rem;
  font-weight: 700;
}

.profile-name {
  margin: 8px 0 2px;
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--admin-text);
}

.profile-role {
  margin: 0;
  font-size: 0.85rem;
  color: var(--admin-text-muted);
}

.profile-bar__actions {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 280px;
  justify-content: flex-end;
}

.btn-accent {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 10px 22px;
  border: 0;
  border-radius: 999px;
  background: var(--theme);
  color: #fff;
  font-weight: 600;
  font-size: 0.88rem;
  cursor: pointer;
  text-decoration: none;
  transition: opacity 0.2s, transform 0.15s;
}

.btn-accent:hover {
  opacity: 0.92;
  transform: translateY(-1px);
  color: #fff;
}

.btn-accent-sm {
  padding: 7px 16px;
  font-size: 0.82rem;
}

.btn-accent-ghost {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 14px;
  border: 0;
  border-radius: 999px;
  background: transparent;
  color: var(--accent);
  font-weight: 500;
  font-size: 0.85rem;
  cursor: pointer;
  transition: background 0.2s;
  text-decoration: none;
}

.btn-accent-ghost:hover {
  background: var(--accent-soft);
  color: var(--accent);
}

.tabs-wrapper {
  background: var(--accent-light);
  border-radius: var(--radius);
  margin-top: 16px;
  padding: 0 32px;
}

.tabs-nav {
  display: flex;
  gap: 4px;
}

.tab-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 12px 18px;
  border: 0;
  background: transparent;
  color: var(--admin-text-muted);
  font-size: 0.88rem;
  font-weight: 500;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
}

.tab-btn:hover {
  color: var(--accent);
  background: rgba(var(--theme-rgb), 0.04);
}

.tab-btn.active {
  color: var(--accent);
  border-bottom-color: var(--accent);
  font-weight: 600;
}

.profile-content {
  margin-top: 20px;
}

.content-layout {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 24px;
  align-items: start;
}

.content-layout--centered {
  grid-template-columns: 1fr;
  max-width: 600px;
  margin: 0 auto;
}

.card-custom {
  background: var(--admin-surface);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 24px;
  margin-bottom: 20px;
  border: 0;
}

.card-title {
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 0 0 12px;
  font-size: 1rem;
  font-weight: 700;
  color: var(--admin-text);
}

.card-title svg {
  color: var(--accent);
  flex: none;
}

.card-text {
  margin: 0 0 16px;
  color: var(--admin-text-muted);
  font-size: 0.9rem;
  line-height: 1.6;
}

.info-rows {
  display: grid;
  gap: 12px;
}

.info-row {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.88rem;
  color: var(--admin-text-muted);
}

.info-row svg {
  flex: none;
  color: var(--accent);
  opacity: 0.7;
}

.form-fields {
  display: grid;
  gap: 14px;
}

.field-label {
  display: block;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--admin-text);
  margin-bottom: 4px;
}

.field-input {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid var(--admin-border);
  border-radius: 10px;
  font-size: 0.9rem;
  outline: none;
  background: var(--admin-surface);
  color: var(--admin-text);
  transition: border-color 0.2s;
}

.field-input:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-soft);
}

.field-input.is-invalid {
  border-color: #dc2626;
}

.field-input:disabled {
  background: var(--admin-bg);
  color: var(--admin-text-muted);
}

.edit-actions {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}

.form-success {
  margin: 12px 0 0;
  padding: 10px 14px;
  border-radius: 10px;
  background: var(--accent-soft);
  color: var(--accent);
  font-size: 0.85rem;
}

.form-error {
  margin: 12px 0 0;
  padding: 10px 14px;
  border-radius: 10px;
  background: rgba(220, 38, 38, 0.08);
  color: #dc2626;
  font-size: 0.85rem;
}

.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}

.avatar-upload-row {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 20px;
}

.avatar-upload-frame {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  overflow: hidden;
  position: relative;
  cursor: pointer;
  border: 2px solid var(--accent-light);
}

.avatar-upload-frame img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.avatar-upload-frame .avatar-placeholder-sm {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--accent), var(--theme-bright));
  color: #fff;
  font-weight: 700;
  font-size: 1.3rem;
}

/* ─── Settings Grid ─── */
.settings-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  align-items: start;
}

@media (max-width: 860px) {
  .settings-grid {
    grid-template-columns: 1fr;
  }
}

/* ─── Toggle Switch ─── */
.toggle-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 12px 0;
  border-bottom: 1px solid var(--admin-border);
}

.toggle-row:last-child {
  border-bottom: none;
}

.toggle-info {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  min-width: 0;
}

.toggle-info svg {
  flex-shrink: 0;
  color: var(--accent);
  margin-top: 2px;
}

.toggle-info > div {
  display: grid;
  gap: 2px;
}

.toggle-info strong {
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--admin-text);
}

.toggle-info span {
  font-size: 0.78rem;
  color: var(--admin-text-muted);
}

.toggle-switch {
  position: relative;
  display: inline-block;
  width: 40px;
  height: 22px;
  flex-shrink: 0;
}

.toggle-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.toggle-slider {
  position: absolute;
  cursor: pointer;
  inset: 0;
  background: #d1d5db;
  border-radius: 999px;
  transition: background 0.2s;
}

.toggle-slider::before {
  content: "";
  position: absolute;
  left: 3px;
  bottom: 3px;
  width: 16px;
  height: 16px;
  background: #fff;
  border-radius: 50%;
  transition: transform 0.2s;
}

.toggle-switch input:checked + .toggle-slider {
  background: var(--accent);
}

.toggle-switch input:checked + .toggle-slider::before {
  transform: translateX(18px);
}

/* ─── Theme Options ─── */
.theme-options {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.theme-option {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 18px;
  border: 2px solid var(--admin-border);
  border-radius: 12px;
  background: var(--admin-surface);
  cursor: pointer;
  transition: all 0.2s;
}

.theme-option:hover {
  border-color: var(--accent);
  background: var(--accent-soft);
}

.theme-option.active {
  border-color: var(--accent);
  background: var(--accent-soft);
}

.theme-option svg {
  color: var(--accent);
}

.theme-option strong {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--admin-text);
}

/* ─── System Colors ─── */
.color-section-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 4px 0 10px;
  font-size: 0.82rem;
  font-weight: 700;
  letter-spacing: .03em;
  text-transform: uppercase;
  color: var(--admin-text-muted);
}

.swatch-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 14px;
}

.swatch {
  position: relative;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  border: 3px solid var(--admin-surface);
  box-shadow: 0 0 0 2px var(--admin-border);
  cursor: pointer;
  transition: transform .15s, box-shadow .15s;
  padding: 0;
}

.swatch:hover { transform: scale(1.1); }

.swatch.active {
  box-shadow: 0 0 0 2px var(--admin-text);
}

.swatch.active::after {
  content: "✓";
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 14px;
  font-weight: 800;
  text-shadow: 0 1px 2px rgba(0, 0, 0, .4);
}

.custom-color-row {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
  font-size: 0.85rem;
  color: var(--admin-text-muted);
}

.color-input {
  width: 42px;
  height: 32px;
  padding: 2px;
  border: 1px solid var(--admin-border);
  border-radius: 8px;
  background: var(--admin-surface);
  cursor: pointer;
}

.color-hex {
  font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
  font-size: 0.8rem;
  color: var(--admin-text);
}

.light-presets {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 14px;
}

.light-preset {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 10px;
  border: 1.5px solid var(--admin-border);
  border-radius: 999px;
  background: var(--admin-surface);
  color: var(--admin-text);
  font-size: 0.78rem;
  font-weight: 600;
  cursor: pointer;
  transition: border-color .15s, background .15s;
}

.light-preset:hover,
.light-preset.active {
  border-color: var(--accent);
  background: var(--accent-soft);
}

.light-preset .dots {
  display: inline-flex;
  gap: 2px;
}

.light-preset .dots i {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  box-shadow: 0 0 0 .5px rgba(0, 0, 0, .15);
}

.light-pickers {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 8px;
  margin-bottom: 14px;
}

.light-picker {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  font-size: 0.72rem;
  color: var(--admin-text-muted);
}

.light-picker .bulb-preview {
  width: 12px;
  height: 18px;
  border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%;
  box-shadow: 0 2px 8px 2px currentColor;
  outline: 1px solid rgba(15, 23, 42, .18);
  outline-offset: -1px;
  animation: xm-glow 1.6s ease-in-out infinite;
}

.light-picker:nth-child(2) .bulb-preview { animation-delay: .3s; }
.light-picker:nth-child(3) .bulb-preview { animation-delay: .6s; }
.light-picker:nth-child(4) .bulb-preview { animation-delay: .9s; }
.light-picker:nth-child(5) .bulb-preview { animation-delay: 1.2s; }

.color-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px;
  margin-top: 6px;
}

/* ─── Snow in the theme setting cards ─── */
.snowy-card {
  position: relative;
  overflow: hidden;
  isolation: isolate;
}

.snowy-card > :not(.card-snow) {
  position: relative;
  z-index: 1;
}

.card-snow {
  position: absolute;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  overflow: hidden;
}

.card-snow span {
  position: absolute;
  top: -14px;
  line-height: 1;
  color: #93c5fd;
  opacity: .75;
  text-shadow: 0 0 3px rgba(59, 130, 246, .3);
  animation: card-snow-fall linear infinite;
}

[data-theme="dark"] .card-snow span {
  color: #fff;
  opacity: .55;
  text-shadow: 0 0 4px rgba(255, 255, 255, .5);
}

@keyframes card-snow-fall {
  0%   { top: -14px;              transform: translateX(0) rotate(0deg); }
  50%  {                          transform: translateX(var(--drift, 10px)) rotate(180deg); }
  100% { top: calc(100% + 14px);  transform: translateX(0) rotate(360deg); }
}

/* ─── Reset-to-default popup ─── */
.reset-modal {
  --accent: var(--admin-primary);
  --accent-soft: color-mix(in srgb, var(--admin-primary) 10%, transparent);
  position: fixed;
  inset: 0;
  z-index: 2000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
}

.reset-modal[hidden] { display: none; }

.reset-modal__backdrop {
  position: absolute;
  inset: 0;
  background: rgba(15, 23, 42, .55);
  backdrop-filter: blur(4px);
  opacity: 0;
  transition: opacity .25s ease;
}

.reset-modal__dialog {
  position: relative;
  width: min(430px, 100%);
  border-radius: 22px;
  overflow: hidden;
  background: var(--admin-surface);
  box-shadow: 0 24px 60px rgba(0, 0, 0, .35);
  transform: scale(.7) translateY(30px);
  opacity: 0;
  transition: transform .45s cubic-bezier(.34, 1.56, .64, 1), opacity .25s ease;
}

.reset-modal.is-open .reset-modal__backdrop { opacity: 1; }
.reset-modal.is-open .reset-modal__dialog { transform: none; opacity: 1; }

.reset-modal__x {
  position: absolute;
  top: 10px;
  right: 12px;
  z-index: 3;
  width: 30px;
  height: 30px;
  border: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, .2);
  color: #fff;
  font-size: 18px;
  line-height: 1;
  cursor: pointer;
  transition: background .15s, transform .2s;
}

.reset-modal__x:hover { background: rgba(255, 255, 255, .35); transform: rotate(90deg); }

.reset-modal__header {
  position: relative;
  height: 130px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  background:
    radial-gradient(circle at 20% 20%, rgba(255, 255, 255, .18), transparent 45%),
    linear-gradient(135deg, #b91c1c 0%, #7f1d1d 45%, #14532d 100%);
}

.reset-modal__header .card-snow span { color: #fff; opacity: .8; text-shadow: 0 0 4px rgba(255, 255, 255, .7); }

.reset-gift { position: relative; z-index: 1; animation: reset-gift-wiggle 2.4s ease-in-out infinite; filter: drop-shadow(0 6px 10px rgba(0, 0, 0, .35)); }
.reset-gift-lid { transform-box: fill-box; transform-origin: 50% 100%; animation: reset-lid-pop 2.4s ease-in-out infinite; }
.reset-gift-spark { opacity: 0; transform-box: fill-box; transform-origin: center; animation: reset-spark 2.4s ease-out infinite; }
.reset-gift-spark:nth-of-type(2) { animation-delay: .1s; }
.reset-gift-spark:nth-of-type(3) { animation-delay: .2s; }

@keyframes reset-gift-wiggle {
  0%, 60%, 100% { transform: rotate(0); }
  65% { transform: rotate(-8deg); }
  70% { transform: rotate(8deg); }
  75% { transform: rotate(-5deg); }
  80% { transform: rotate(4deg); }
  85% { transform: rotate(0); }
}
@keyframes reset-lid-pop {
  0%, 20%, 50%, 100% { transform: translateY(0) rotate(0); }
  30% { transform: translateY(-12px) rotate(-12deg); }
  40% { transform: translateY(-6px) rotate(-6deg); }
}
@keyframes reset-spark {
  0%, 22% { opacity: 0; transform: scale(.2); }
  30%     { opacity: 1; transform: scale(1.2); }
  48%     { opacity: 0; transform: scale(.6) translateY(-6px); }
  100%    { opacity: 0; }
}

.reset-modal__bulbs {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 6px;
  z-index: 2;
  display: flex;
  justify-content: space-around;
  padding: 0 14px;
  border-top: 1px solid rgba(255, 255, 255, .35);
}

.reset-modal__bulbs i {
  width: 7px;
  height: 11px;
  margin-top: 2px;
  border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%;
  background: var(--c);
  box-shadow: 0 2px 8px 1px var(--c);
  animation: reset-bulb 1.4s ease-in-out infinite;
}
.reset-modal__bulbs i:nth-child(even) { margin-top: 4px; }
.reset-modal__bulbs i:nth-child(5n+2) { animation-delay: .28s; }
.reset-modal__bulbs i:nth-child(5n+3) { animation-delay: .56s; }
.reset-modal__bulbs i:nth-child(5n+4) { animation-delay: .84s; }
.reset-modal__bulbs i:nth-child(5n+5) { animation-delay: 1.12s; }

@keyframes reset-bulb {
  0%, 100% { opacity: 1; }
  50%      { opacity: .35; box-shadow: none; }
}

.reset-modal__body { padding: 22px 24px 24px; text-align: center; }

.reset-modal__body h4 {
  margin: 0 0 6px;
  font-size: 1.15rem;
  font-weight: 800;
  color: var(--admin-text);
}

.reset-modal__body p {
  margin: 0 0 18px;
  font-size: .88rem;
  line-height: 1.55;
  color: var(--admin-text-muted);
}

.reset-compare {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  margin-bottom: 22px;
  padding: 14px;
  border-radius: 14px;
  background: color-mix(in srgb, var(--admin-primary) 6%, var(--admin-surface));
  border: 1px dashed var(--admin-border);
}

.reset-compare__col {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  min-width: 110px;
}

.reset-compare__label {
  font-size: .7rem;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--admin-text-muted);
}

.reset-compare__swatch {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  border: 3px solid var(--admin-surface);
  box-shadow: 0 0 0 2px var(--admin-border), 0 4px 10px rgba(0, 0, 0, .12);
}

.reset-compare__bulbs { display: flex; gap: 4px; }
.reset-compare__bulbs i {
  width: 8px;
  height: 12px;
  border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%;
  background: var(--c);
  box-shadow: 0 1px 5px var(--c);
}

.reset-compare__arrow {
  font-size: 1.4rem;
  color: var(--accent);
  animation: reset-arrow 1.2s ease-in-out infinite;
}
@keyframes reset-arrow {
  0%, 100% { transform: translateX(-3px); }
  50%      { transform: translateX(4px); }
}

.reset-modal__actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.reset-modal__actions .btn-accent-ghost { border: 1.5px solid var(--admin-border); padding: 9px 18px; }
.reset-modal__actions .btn-accent { background: linear-gradient(135deg, #dc2626, #b91c1c); padding: 10px 22px; }
.reset-modal__actions .btn-accent:disabled { opacity: .7; cursor: wait; transform: none; }

.reset-spinner {
  width: 14px;
  height: 14px;
  border: 2px solid rgba(255, 255, 255, .4);
  border-top-color: #fff;
  border-radius: 50%;
  animation: reset-spin .7s linear infinite;
}
@keyframes reset-spin { to { transform: rotate(360deg); } }

/* Success state */
.reset-modal__done { display: none; padding: 26px 24px 30px; text-align: center; }
.reset-modal.is-done .reset-modal__body { display: none; }
.reset-modal.is-done .reset-modal__done { display: block; }
.reset-modal.is-done .reset-gift { display: none; }

.reset-done-check {
  display: none;
  position: relative;
  z-index: 1;
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: #fff;
  color: #16a34a;
  align-items: center;
  justify-content: center;
  font-size: 34px;
  font-weight: 900;
  box-shadow: 0 6px 16px rgba(0, 0, 0, .25);
  animation: reset-check-pop .5s cubic-bezier(.34, 1.56, .64, 1);
}
.reset-modal.is-done .reset-done-check { display: flex; }
@keyframes reset-check-pop {
  from { transform: scale(0) rotate(-90deg); }
  to   { transform: scale(1) rotate(0); }
}

.reset-modal__done h4 { margin: 0 0 4px; font-size: 1.15rem; font-weight: 800; color: var(--admin-text); }
.reset-modal__done p  { margin: 0; font-size: .88rem; color: var(--admin-text-muted); }

@media (prefers-reduced-motion: reduce) {
  .card-snow { display: none; }
  .reset-modal *, .reset-modal__dialog { animation: none !important; transition: none !important; }
}

@media (max-width: 860px) {
  .profile-bar {
    flex-direction: column;
    padding: 0 20px 20px;
    gap: 12px;
  }

  .profile-bar__avatar {
    margin-top: -48px;
  }

  .profile-bar__actions {
    min-width: unset;
    justify-content: center;
  }

  .content-layout {
    grid-template-columns: 1fr;
  }

  .content-layout--centered {
    max-width: 100%;
  }

  .tabs-wrapper {
    padding: 0 16px;
    overflow-x: auto;
  }

  .tabs-nav {
    width: max-content;
  }
}
</style>

<div class="profile-page">
  <div class="cover-banner"></div>

  <div class="profile-bar">
    <div class="profile-bar__avatar">
      <div class="avatar-frame">
        @if ($user->image_url)
          <img src="{{ asset('storage/' . $user->image_url) }}" alt="{{ $user->name }}" class="avatar-img">
        @else
          <div class="avatar-placeholder">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        @endif
      </div>
      <h1 class="profile-name">{{ $user->name }}</h1>
      <p class="profile-role">{{ ucfirst($user->role) }}</p>
    </div>

    <div class="profile-bar__actions">
      <a href="{{ route('admin.dashboard') }}" class="btn-accent btn-accent-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        {{ __('Dashboard') }}
      </a>
    </div>
  </div>

  <div class="tabs-wrapper">
    <div class="tabs-nav">
      <button class="tab-btn active" data-tab="profile">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        {{ __('Profile') }}
      </button>
      <button class="tab-btn" data-tab="settings">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        {{ __('Settings') }}
      </button>
    </div>
  </div>

  <div class="profile-content">

    <div class="tab-content active" id="tab-profile">
      <div class="content-layout">
        <aside>
          <div class="card-custom">
            <h3 class="card-title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              {{ __('Introduction') }}
            </h3>
            <p class="card-text">{{ __('Member since') }} {{ $user->created_at?->format('F Y') ?? __('N/A') }}.</p>
            <div class="info-rows">
              <div class="info-row">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                <span>{{ $user->email }}</span>
              </div>
              @if($user->phone)
              <div class="info-row">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>{{ $user->phone }}</span>
              </div>
              @endif
              @if($user->address)
              <div class="info-row">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>{{ $user->address }}</span>
              </div>
              @endif
              <div class="info-row">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>{{ __('Joined') }} {{ $user->created_at?->format('F Y') }}</span>
              </div>
            </div>
          </div>
        </aside>

        <main>
          <div class="card-custom">
            <h3 class="card-title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              {{ __('Admin Overview') }}
            </h3>
            <p class="card-text">{{ __('Welcome back') }}, {{ $user->name }}! {{ __('Use the sidebar to manage your store.') }}</p>
            <div class="d-flex gap-2 flex-wrap">
              <a href="{{ route('admin.products.index') }}" class="btn-accent btn-accent-sm">{{ __('Products') }}</a>
              <a href="{{ route('admin.orders.index') }}" class="btn-accent btn-accent-sm">{{ __('Orders') }}</a>
              <a href="{{ route('admin.customers') }}" class="btn-accent btn-accent-sm">{{ __('Customers') }}</a>
              <a href="{{ route('admin.reviews.index') }}" class="btn-accent btn-accent-sm">{{ __('Reviews') }}</a>
            </div>
          </div>
        </main>
      </div>
    </div>

    <div class="tab-content" id="tab-settings">
      <div class="settings-grid">
        {{-- Edit Profile --}}
        <div class="card-custom">
          <h3 class="card-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            {{ __('Edit Profile') }}
          </h3>

          @if (session('status'))
            <div class="form-success">{{ session('status') }}</div>
          @endif

          @if (session('error'))
            <div class="form-error">{{ session('error') }}</div>
          @endif

          <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="avatar-upload-row">
              <div class="avatar-upload-frame">
                @if ($user->image_url)
                  <img src="{{ asset('storage/' . $user->image_url) }}" alt="Avatar">
                @else
                  <div class="avatar-placeholder-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                @endif
              </div>
              <div>
                <a href="#" class="btn-accent-ghost btn-accent-ghost-sm" onclick="document.getElementById('imageInput').click(); return false;">{{ __('Upload photo') }}</a>
                <input type="file" name="image" id="imageInput" accept="image/*" hidden>
                @error('image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-fields">
              <div>
                <label class="field-label">{{ __('Full Name') }}</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="field-input @error('name') is-invalid @enderror" required>
                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="field-label">{{ __('Email') }}</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="field-input @error('email') is-invalid @enderror" required>
                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="field-label">{{ __('Phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="field-input @error('phone') is-invalid @enderror" placeholder="{{ __('Optional') }}">
                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="field-label">{{ __('Address') }}</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}" class="field-input @error('address') is-invalid @enderror" placeholder="{{ __('Optional') }}">
                @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="field-label">{{ __('New Password') }} <span class="text-muted fw-normal">{{ __('(leave blank to keep current)') }}</span></label>
                <div class="position-relative">
                  <input type="password" name="password" id="admin-new-password" class="field-input @error('password') is-invalid @enderror" placeholder="{{ __('New password') }}" style="padding-right: 40px;">
                  <button type="button" onclick="togglePwd('admin-new-password', this)" tabindex="-1"
                    class="position-absolute top-50 end-0 translate-middle-y btn border-0 d-flex align-items-center text-muted" style="padding: 8px 12px;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                      <circle cx="12" cy="12" r="3"/>
                    </svg>
                  </button>
                </div>
                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
              </div>
              <div>
                <label class="field-label">{{ __('Confirm Password') }}</label>
                <div class="position-relative">
                  <input type="password" name="password_confirmation" id="admin-confirm-password" class="field-input" placeholder="{{ __('Confirm password') }}" style="padding-right: 40px;">
                  <button type="button" onclick="togglePwd('admin-confirm-password', this)" tabindex="-1"
                    class="position-absolute top-50 end-0 translate-middle-y btn border-0 d-flex align-items-center text-muted" style="padding: 8px 12px;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                      <circle cx="12" cy="12" r="3"/>
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <div class="edit-actions">
              <button type="submit" class="btn-accent">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                {{ __('Save Changes') }}
              </button>
            </div>
          </form>
        </div>

        <div>
          {{-- Notification Controls --}}
          <div class="card-custom">
            <h3 class="card-title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
              {{ __('Notification Preferences') }}
            </h3>
            <p class="card-text">{{ __('Choose which notifications you want to receive.') }}</p>

            @php $userPrefs = $user->notification_preferences ?? []; @endphp
            <div class="form-fields">
              @php
                $notifPrefs = [
                  'order_updates' => ['label' => __('Order Updates'), 'desc' => __('Get notified when orders are placed or status changes'), 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                  'new_promotions' => ['label' => __('New Promotions'), 'desc' => __('Receive alerts when promotions are created'), 'icon' => 'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7'],
                  'low_stock' => ['label' => __('Low Stock Alerts'), 'desc' => __('Get warned when products run low on stock'), 'icon' => 'M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                  'new_products' => ['label' => __('New Products'), 'desc' => __('Notifications when new products are added'), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                  'review_alerts' => ['label' => __('Review Alerts'), 'desc' => __('Get notified when customers leave reviews'), 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                ];
              @endphp
              @foreach ($notifPrefs as $key => $pref)
                <div class="toggle-row">
                  <div class="toggle-info">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $pref['icon'] }}"/></svg>
                    <div>
                      <strong>{{ $pref['label'] }}</strong>
                      <span>{{ $pref['desc'] }}</span>
                    </div>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" class="notif-toggle" data-key="{{ $key }}" {{ ($userPrefs[$key] ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                  </label>
                </div>
              @endforeach
              <div id="notifFeedback" class="form-success d-none" style="margin:8px 0 0;padding:6px 12px;font-size:0.8rem;">{{ __('Saved') }}</div>
            </div>
          </div>

          {{-- Theme Controls --}}
          <div class="card-custom snowy-card">
            @include('admin.partials.card-snow', ['count' => 12])
            <h3 class="card-title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
              {{ __('Theme') }}
            </h3>
            <p class="card-text">{{ __('Switch between light and dark mode.') }}</p>

            <div class="theme-options">
              <button class="theme-option active" onclick="setTheme('light')">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                <strong>{{ __('Light') }}</strong>
              </button>
              <button class="theme-option" onclick="setTheme('dark')">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                <strong>{{ __('Dark') }}</strong>
              </button>
            </div>
          </div>

          {{-- System Colors (admins only, applies to every user) --}}
          @if ($user->isAdmin())
            @php
              $themePrimary = \App\Support\ThemeSettings::primary();
              $lightColors = \App\Support\ThemeSettings::lightColors();
            @endphp
            <div class="card-custom snowy-card" id="systemColorsCard">
              @include('admin.partials.card-snow', ['count' => 26])
              <h3 class="card-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="1.5"/><circle cx="17.5" cy="10.5" r="1.5"/><circle cx="8.5" cy="7.5" r="1.5"/><circle cx="6.5" cy="12.5" r="1.5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.5-.75 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c3.31 0 6-2.69 6-6 0-4.96-4.49-9-10-9z"/></svg>
                {{ __('System Colors') }}
              </h3>
              <p class="card-text">{{ __('Customize the colors of the whole admin panel and the Christmas lights. Changes preview instantly and apply to every user once saved.') }}</p>

              {{-- Theme color --}}
              <div class="color-section-label">{{ __('Theme color') }}</div>
              <div class="swatch-grid">
                @foreach (\App\Support\ThemeSettings::THEME_PRESETS as $key => [$label, $hex])
                  <button type="button" class="swatch theme-swatch {{ $hex === $themePrimary ? 'active' : '' }}"
                    data-color="{{ $hex }}" title="{{ __($label) }}" aria-label="{{ __($label) }}"
                    style="background: {{ $hex }};"></button>
                @endforeach
              </div>
              <div class="custom-color-row">
                <input type="color" id="themeColorInput" class="color-input" value="{{ $themePrimary }}" aria-label="{{ __('Custom theme color') }}">
                <span>{{ __('Custom color') }}</span>
                <span class="color-hex" id="themeColorHex">{{ $themePrimary }}</span>
              </div>

              {{-- Christmas lights --}}
              <div class="color-section-label">🎄 {{ __('Christmas lights') }}</div>
              <div class="light-presets">
                @foreach (\App\Support\ThemeSettings::LIGHT_PRESETS as $key => [$label, $colors])
                  <button type="button" class="light-preset {{ $colors === $lightColors ? 'active' : '' }}" data-colors="{{ implode(',', $colors) }}">
                    <span class="dots">@foreach ($colors as $c)<i style="background: {{ $c }};"></i>@endforeach</span>
                    {{ __($label) }}
                  </button>
                @endforeach
                <button type="button" class="light-preset" id="lightsMatchTheme">
                  <span class="dots"><i class="match-dot"></i><i class="match-dot"></i><i class="match-dot"></i></span>
                  {{ __('Match theme') }}
                </button>
              </div>
              <div class="light-pickers">
                @foreach ($lightColors as $i => $c)
                  <label class="light-picker">
                    <span class="bulb-preview" style="background: {{ $c }}; color: {{ $c }};"></span>
                    <input type="color" class="color-input light-color-input" data-index="{{ $i }}" value="{{ $c }}" aria-label="{{ __('Bulb color') }} {{ $i + 1 }}">
                    {{ __('Bulb') }} {{ $i + 1 }}
                  </label>
                @endforeach
              </div>

              <div class="color-actions">
                <button type="button" class="btn-accent btn-accent-sm" id="saveSystemColors">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                  {{ __('Save for everyone') }}
                </button>
                <button type="button" class="btn-accent-ghost btn-accent-ghost-sm" id="resetSystemColors">{{ __('Reset to defaults') }}</button>
              </div>
              <div id="colorsFeedback" class="form-success d-none" style="padding:6px 12px;font-size:0.8rem;"></div>
            </div>

            {{-- Reset-to-default popup (moved to <body> by JS) --}}
            @php $defaultLights = \App\Support\ThemeSettings::LIGHT_PRESETS['classic'][1]; @endphp
            <div class="reset-modal" id="resetColorsModal" role="dialog" aria-modal="true" aria-labelledby="resetModalTitle" hidden>
              <div class="reset-modal__backdrop" data-reset-close></div>
              <div class="reset-modal__dialog">
                <button type="button" class="reset-modal__x" data-reset-close aria-label="{{ __('Close') }}">×</button>

                <div class="reset-modal__header">
                  @include('admin.partials.card-snow', ['count' => 16])

                  <svg class="reset-gift" width="70" height="70" viewBox="0 0 60 60" aria-hidden="true">
                    <text class="reset-gift-spark" x="6" y="18" font-size="10" fill="#fde047">✦</text>
                    <text class="reset-gift-spark" x="46" y="14" font-size="8" fill="#fff">✦</text>
                    <text class="reset-gift-spark" x="50" y="30" font-size="7" fill="#fde047">✦</text>
                    <rect x="10" y="27" width="40" height="29" rx="3" fill="#16a34a" />
                    <rect x="10" y="27" width="40" height="5" fill="#15803d" />
                    <rect x="27" y="27" width="6" height="29" fill="#facc15" />
                    <g class="reset-gift-lid">
                      <rect x="7" y="19" width="46" height="10" rx="2.5" fill="#22c55e" />
                      <rect x="27" y="19" width="6" height="10" fill="#fde047" />
                      <path d="M30 19 C22 8 14 12 20 18 Z" fill="#facc15" stroke="#eab308" stroke-width="1" />
                      <path d="M30 19 C38 8 46 12 40 18 Z" fill="#facc15" stroke="#eab308" stroke-width="1" />
                      <circle cx="30" cy="18.5" r="3" fill="#eab308" />
                    </g>
                  </svg>
                  <div class="reset-done-check">✓</div>

                  <div class="reset-modal__bulbs">
                    @for ($i = 0; $i < 15; $i++)
                      <i style="--c: {{ $defaultLights[$i % 5] }};"></i>
                    @endfor
                  </div>
                </div>

                <div class="reset-modal__body">
                  <h4 id="resetModalTitle">{{ __('Reset colors to default?') }}</h4>
                  <p>{{ __('The theme color and Christmas lights will go back to the original look for every user.') }}</p>

                  <div class="reset-compare">
                    <div class="reset-compare__col">
                      <span class="reset-compare__label">{{ __('Now') }}</span>
                      <span class="reset-compare__swatch" id="resetNowSwatch"></span>
                      <span class="reset-compare__bulbs" id="resetNowBulbs"></span>
                    </div>
                    <div class="reset-compare__arrow">➜</div>
                    <div class="reset-compare__col">
                      <span class="reset-compare__label">{{ __('After reset') }}</span>
                      <span class="reset-compare__swatch" style="background: {{ \App\Support\ThemeSettings::DEFAULT_PRIMARY }};"></span>
                      <span class="reset-compare__bulbs">
                        @foreach ($defaultLights as $c)<i style="--c: {{ $c }};"></i>@endforeach
                      </span>
                    </div>
                  </div>

                  <div class="reset-modal__actions">
                    <button type="button" class="btn-accent-ghost" data-reset-close>{{ __('Keep my colors') }}</button>
                    <button type="button" class="btn-accent" id="resetConfirmBtn">
                      <span class="reset-confirm-label">🎄 {{ __('Yes, reset') }}</span>
                    </button>
                  </div>
                </div>

                <div class="reset-modal__done">
                  <h4>{{ __('All fresh again!') }} ✨</h4>
                  <p>{{ __('The default colors are back for everyone.') }}</p>
                </div>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabBtns = document.querySelectorAll('.tab-btn');
  tabBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      tabBtns.forEach(function(b) { b.classList.remove('active'); });
      document.querySelectorAll('.tab-content').forEach(function(tc) { tc.classList.remove('active'); });
      btn.classList.add('active');
      document.getElementById('tab-' + btn.getAttribute('data-tab')).classList.add('active');
    });
  });

  // Theme toggle — sync with layout
  window.setTheme = function(theme) {
    document.querySelectorAll('.theme-option').forEach(function(btn) {
      btn.classList.toggle('active', btn.querySelector('strong')?.textContent.toLowerCase() === theme);
    });
    // Smoothly transition all colors while switching
    document.documentElement.classList.add('theme-transition');
    setTimeout(function() { document.documentElement.classList.remove('theme-transition'); }, 400);
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('admin_theme', theme);
    var icon = document.getElementById('themeIcon');
    if (icon) {
      icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    }
  };

  // Notification toggles — save via AJAX
  document.querySelectorAll('.notif-toggle').forEach(function(cb) {
    cb.addEventListener('change', function() {
      var key = this.getAttribute('data-key');
      var val = this.checked;
      var formData = new FormData();
      formData.append('key', key);
      formData.append('value', val ? '1' : '0');
      fetch('{{ route('admin.notifications.preferences') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData,
      }).then(function(r) { return r.json(); }).then(function(data) {
        var fb = document.getElementById('notifFeedback');
        if (data.success) {
          fb.textContent = '{{ __("Preference saved") }}';
          fb.className = 'form-success';
        } else {
          fb.textContent = data.message || '{{ __("Error saving preference") }}';
          fb.className = 'form-error';
        }
        fb.classList.remove('d-none');
        setTimeout(function() { fb.classList.add('d-none'); }, 2500);
      });
    });
  });

  // ─── System Colors: live preview, save, reset ───
  (function () {
    var card = document.getElementById('systemColorsCard');
    if (!card) return;

    var DEFAULT_PRIMARY = '{{ \App\Support\ThemeSettings::DEFAULT_PRIMARY }}';
    var DEFAULT_LIGHTS = @json(\App\Support\ThemeSettings::LIGHT_PRESETS['classic'][1]);
    var state = {
      primary: document.getElementById('themeColorInput').value,
      lights: Array.prototype.map.call(card.querySelectorAll('.light-color-input'), function (i) { return i.value; }),
    };

    // Same color math as App\Support\ThemeSettings (PHP) so the preview matches the saved result.
    function rgb(hex) { hex = hex.replace('#', ''); return [0, 2, 4].map(function (i) { return parseInt(hex.substr(i, 2), 16); }); }
    function mix(a, b, w) {
      var x = rgb(a), y = rgb(b);
      return '#' + x.map(function (v, i) { return ('0' + Math.round(v * w + y[i] * (1 - w)).toString(16)).slice(-2); }).join('');
    }
    function themeCss(p) {
      if (p.toLowerCase() === DEFAULT_PRIMARY) return '';
      var c = rgb(p), bg = mix(p, '#ffffff', 0.05);
      return ':root { --admin-primary: ' + p + '; --admin-primary-light: ' + mix(p, '#ffffff', 0.10) + '; --admin-primary-dark: ' + mix(p, '#000000', 0.80) + '; --admin-bg: ' + bg + '; --grid-line: ' + mix(p, '#ffffff', 0.18) + '; '
        + '--theme: ' + p + '; --theme-rgb: ' + c.join(', ') + '; --theme-strong: ' + mix(p, '#000000', 0.80) + '; --theme-deep: ' + mix(p, '#000000', 0.45)
        + '; --theme-bright: ' + mix(p, '#ffffff', 0.85) + '; --theme-light: ' + mix(p, '#ffffff', 0.65) + '; --theme-pale: ' + mix(p, '#ffffff', 0.45)
        + '; --theme-softer: ' + mix(p, '#ffffff', 0.30) + '; --theme-soft: ' + mix(p, '#ffffff', 0.18) + '; } '
        + '[data-theme="dark"] { --admin-primary: ' + mix(p, '#ffffff', 0.65) + '; --admin-primary-light: ' + mix(p, '#0f172a', 0.30) + '; --admin-primary-dark: ' + mix(p, '#ffffff', 0.45) + '; --admin-bg: #0f172a; --grid-line: rgba(' + c.join(', ') + ', 0.25); } '
        + 'html { background: ' + bg + '; } html[data-theme="dark"] { background: #0f172a; }';
    }
    function themeShades(p) {
      return [p, mix(p, '#ffffff', 0.55), mix(p, '#000000', 0.75), mix(p, '#ffffff', 0.30), '#facc15'];
    }

    function applyPrimary(p) {
      state.primary = p.toLowerCase();
      document.getElementById('systemThemeCss').textContent = themeCss(state.primary);
      document.getElementById('themeColorInput').value = state.primary;
      document.getElementById('themeColorHex').textContent = state.primary;
      card.querySelectorAll('.theme-swatch').forEach(function (s) { s.classList.toggle('active', s.dataset.color === state.primary); });
      card.querySelectorAll('.match-dot').forEach(function (d, i) { d.style.background = themeShades(state.primary)[i]; });
    }

    function applyLights(colors) {
      state.lights = colors.map(function (c) { return c.toLowerCase(); });
      var navLights = document.getElementById('xmLights');
      card.querySelectorAll('.light-color-input').forEach(function (input, i) {
        input.value = state.lights[i];
        var bulb = input.parentNode.querySelector('.bulb-preview');
        bulb.style.background = state.lights[i];
        bulb.style.color = state.lights[i];
        if (navLights) navLights.style.setProperty('--xm-c' + (i + 1), state.lights[i]);
      });
      var joined = state.lights.join(',');
      card.querySelectorAll('.light-preset[data-colors]').forEach(function (b) { b.classList.toggle('active', b.dataset.colors === joined); });
    }

    card.querySelectorAll('.theme-swatch').forEach(function (s) {
      s.addEventListener('click', function () { applyPrimary(s.dataset.color); });
    });
    document.getElementById('themeColorInput').addEventListener('input', function () { applyPrimary(this.value); });

    card.querySelectorAll('.light-preset[data-colors]').forEach(function (b) {
      b.addEventListener('click', function () { applyLights(b.dataset.colors.split(',')); });
    });
    document.getElementById('lightsMatchTheme').addEventListener('click', function () { applyLights(themeShades(state.primary)); });
    card.querySelectorAll('.light-color-input').forEach(function (input, i) {
      input.addEventListener('input', function () {
        var next = state.lights.slice(); next[i] = this.value; applyLights(next);
      });
    });

    function feedback(ok, msg) {
      var fb = document.getElementById('colorsFeedback');
      fb.textContent = msg;
      fb.className = ok ? 'form-success' : 'form-error';
      setTimeout(function () { fb.classList.add('d-none'); }, 3000);
    }

    function send(body) {
      body.append('_method', 'PUT');
      return fetch('{{ route('admin.settings.colors') }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: body,
      }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
          var ok = res.ok && res.data.success;
          feedback(ok, res.data.message || '{{ __("Could not save colors") }}');
          return ok;
        })
        .catch(function () { feedback(false, '{{ __("Could not save colors") }}'); return false; });
    }

    document.getElementById('saveSystemColors').addEventListener('click', function () {
      var body = new FormData();
      body.append('primary', state.primary);
      state.lights.forEach(function (c) { body.append('lights[]', c); });
      send(body);
    });

    // Reset popup
    var modal = document.getElementById('resetColorsModal');
    var confirmBtn = document.getElementById('resetConfirmBtn');
    var confirmLabel = confirmBtn.innerHTML;
    var lastFocus = null;
    document.body.appendChild(modal); // escape the tab/card stacking context

    function openReset() {
      document.getElementById('resetNowSwatch').style.background = state.primary;
      document.getElementById('resetNowBulbs').innerHTML = state.lights.map(function (c) {
        return '<i style="--c:' + c + '"></i>';
      }).join('');
      lastFocus = document.activeElement;
      modal.hidden = false;
      requestAnimationFrame(function () { modal.classList.add('is-open'); });
      confirmBtn.focus();
    }

    function closeReset() {
      modal.classList.remove('is-open');
      setTimeout(function () {
        modal.hidden = true;
        modal.classList.remove('is-done');
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = confirmLabel;
        if (lastFocus) lastFocus.focus();
      }, 280);
    }

    document.getElementById('resetSystemColors').addEventListener('click', openReset);
    modal.querySelectorAll('[data-reset-close]').forEach(function (el) { el.addEventListener('click', closeReset); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) closeReset();
    });

    confirmBtn.addEventListener('click', function () {
      confirmBtn.disabled = true;
      confirmBtn.innerHTML = '<span class="reset-spinner"></span> {{ __("Resetting…") }}';
      var body = new FormData();
      body.append('reset', '1');
      send(body).then(function (ok) {
        if (!ok) { closeReset(); return; }
        applyPrimary(DEFAULT_PRIMARY);
        applyLights(DEFAULT_LIGHTS);
        modal.classList.add('is-done');
        setTimeout(closeReset, 1800);
      });
    });

    applyPrimary(state.primary);
  })();

  var initialTheme = localStorage.getItem('admin_theme');
  if (!initialTheme) {
    initialTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  setTheme(initialTheme);
});
</script>
@endsection
