<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$csrf = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Website Admin · Nasir</title><script src="https://cdn.tailwindcss.com"></script><link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet"><link rel="stylesheet" href="admin.css">
</head>
<body>
<main class="shell mx-auto">
  <section id="loginView" class="login-card" hidden>
    <a class="back-link" href="<?= htmlspecialchars(route_url('site.home'), ENT_QUOTES, 'UTF-8') ?>">← View website</a>
    <div class="brand-mark">N</div><p class="eyebrow">PRIVATE CONTROL PANEL</p>
    <h1>Welcome back</h1><p class="muted">Sign in to manage your website.</p>
    <form id="loginForm"><label>Email<input id="loginEmail" type="email" autocomplete="username" value="<?= htmlspecialchars(app_config()["admin_email"], ENT_QUOTES, "UTF-8") ?>" required></label><label>Password<input id="loginPassword" type="password" autocomplete="current-password" required></label><button class="primary wide" type="submit">Sign in</button><p id="loginError" class="error" role="alert"></p></form>
  </section>

  <section id="adminView" hidden>
    <header class="topbar"><div><span class="eyebrow">NASIR · WEBSITE ADMIN</span><h1>Dashboard</h1></div><div class="top-actions"><a class="button quiet" target="_blank" href="<?= htmlspecialchars(route_url('site.home'), ENT_QUOTES, 'UTF-8') ?>">Preview site ↗</a><span id="adminEmail" class="muted"></span><button id="logoutButton" class="button quiet">Sign out</button></div></header>
    <div class="layout">
      <nav class="sidebar" aria-label="Dashboard sections">
        <button class="nav-item active" data-tab="settings">⚙️ <span>Settings</span></button>
        <button class="nav-item" data-tab="content">✍️ <span>Content</span></button>
        <button class="nav-item" data-tab="sections">↕️ <span>Sections</span></button>
        <button class="nav-item" data-tab="gallery">🖼️ <span>Gallery</span></button>
        <button class="nav-item" data-tab="backup">💾 <span>Backup &amp; restore</span></button>
      </nav>
      <div class="workspace">
        <div id="notice" class="notice" hidden></div>
        <section class="tab-panel active" id="tab-settings">
          <div class="panel-heading"><div><h2>Website settings</h2><p>Control your title, appearance, contact links, and carousel.</p></div><button class="primary save-site">Save settings</button></div>
          <div class="card"><h3>Search &amp; sharing</h3><div class="form-grid"><label>Browser and share title<input data-path="meta.title" maxlength="180"></label><label>Canonical website URL<input data-path="meta.url" type="url" placeholder="https://example.com"></label><label class="span-2">Search description<textarea data-path="meta.description" maxlength="400" rows="3"></textarea></label><div class="span-2 social-preview-field"><span class="field-label">Social sharing image</span><div class="social-preview-frame"><img id="socialImagePreview" alt="Social sharing image preview"><div id="socialImageEmpty" class="social-preview-empty"><span>▧</span><strong>Image preview</strong><small>Enter an image URL or choose a local image path below.</small></div></div><label class="social-image-path">Image URL or asset path<input id="socialImagePath" data-path="meta.image" type="text" placeholder="https://example.com/preview.jpg or assets/preview.png"></label></div></div></div>
          <div class="card"><h3>Brand images</h3><div class="brand-upload-grid"><label class="upload-box">Logo / profile image<input id="logoUpload" type="file" accept="image/png,image/jpeg,image/webp,image/gif"><img id="logoPreview" alt="Logo preview"><small>JPG, PNG, WebP or GIF · up to 12 MB</small><progress id="logoProgress" max="100" value="0" hidden></progress></label><label class="upload-box">Favicon<input id="faviconUpload" type="file" accept="image/png,image/jpeg,image/webp,image/gif"><img id="faviconPreview" alt="Favicon preview"><small>Square image recommended</small><progress id="faviconProgress" max="100" value="0" hidden></progress></label></div></div>
          <div class="card"><h3>Theme and typography</h3><div class="form-grid"><label>Theme<select id="themeSelect" data-path="design.theme"><option value="midnight">Midnight Amethyst</option><option value="pearl">Pearl Champagne</option><option value="emerald">Emerald Garden</option><option value="rose">Rose Velvet</option><option value="ocean">Ocean Sapphire</option><option value="sakura">Sakura Dawn</option><option value="arctic">Arctic Aurora</option><option value="terracotta">Terracotta Sunset</option><option value="royal">Royal Plum</option><option value="noir">Monochrome Noir</option></select></label><label>Page font<select data-path="design.font"><option>SolaimanLipi</option><option>Raleway</option><option>Playfair Display</option><option>Cinzel</option></select></label><label>Primary color<input data-path="design.colors.primary" type="color"></label><label>Secondary color<input data-path="design.colors.secondary" type="color"></label><label>Accent color<input data-path="design.colors.accent" type="color"></label></div><p class="hint">Each theme pairs a distinct page background and text color with coordinated accent colors.</p></div>
          <div class="card"><h3>Gallery carousel</h3><div class="form-grid"><label>Frame template<select data-path="design.carousel.style"><option value="elegant">Elegant frame</option><option value="polaroid">Polaroid cards</option><option value="cinematic">Cinematic</option></select></label><label>Image overlay<select data-path="design.carousel.overlay"><option value="gradient">Warm gradient</option><option value="soft">Soft glow</option><option value="dark">Deep shade</option><option value="none">No overlay</option></select></label><label>Change image every (seconds)<input data-path="design.carousel.interval" type="number" min="2" max="20" step="1"></label></div></div>
          <div class="card"><h3>Contact visibility</h3><div class="toggle-row"><label class="check"><input data-path="contact.show_phone" type="checkbox"> Show phone number</label><label class="check"><input data-path="contact.show_email" type="checkbox"> Show email address</label></div></div>
          <div class="bottom-save"><button class="primary save-site">Save settings</button></div>
        </section>
        <section class="tab-panel" id="tab-content"><div class="panel-heading"><div><h2>Page content</h2><p>Edit the main headings and copy shown on your website.</p></div><button class="primary save-site">Save content</button></div><div class="card"><div id="contentFields" class="content-fields"></div></div></section>
        <section class="tab-panel" id="tab-sections"><div class="panel-heading"><div><h2>Page sections</h2><p>Drag to reorder. Turn off the check box to hide a section.</p></div><button class="primary save-site">Save sections</button></div><div class="card"><div id="sectionList" class="sortable-list"></div><p class="hint">Drag the handle to change a section’s position. Header and footer can also be hidden.</p></div></section>
        <section class="tab-panel" id="tab-gallery"><div class="panel-heading"><div><h2>Image gallery</h2><p>Preview images, upload with progress, edit captions, hide, delete, and reorder.</p></div><button id="saveGallery" class="primary">Save captions &amp; visibility</button></div>
          <div class="card"><h3>Add photos</h3><label class="dropzone" id="dropzone"><input id="galleryFiles" type="file" accept="image/png,image/jpeg,image/webp,image/gif" multiple><span class="drop-icon">＋</span><strong>Choose images or drop them here</strong><small>Preview all selected photos before upload · 12 MB max per image</small></label><div id="uploadPreviews" class="upload-previews"></div><div class="upload-actions"><label>Caption for new photos<input id="newCaption" value="Family moments"></label><button id="uploadButton" class="primary" disabled>Upload selected photos</button></div><div id="uploadStatus" class="upload-status" aria-live="polite"></div></div>
          <div class="card"><div class="gallery-list-heading"><h3>Current photos</h3><span class="muted">Drag photos to rearrange</span></div><div id="galleryList" class="gallery-list"></div></div>
        </section>
        <section class="tab-panel" id="tab-backup"><div class="panel-heading"><div><h2>Backup &amp; restore</h2><p>Download settings, content, section order, gallery captions, and image files in one archive.</p></div></div><div class="card backup-card"><div class="backup-icon">⬇</div><div><h3>Full website backup</h3><p>Creates a JSON file with your current settings and local images.</p><a class="primary button" href="<?= htmlspecialchars(route_url('api.backup'), ENT_QUOTES, 'UTF-8') ?>">Download full backup</a></div></div><div class="card"><h3>Restore from backup</h3><p class="muted">Restoring replaces current website settings and gallery images.</p><label class="restore-picker">Choose a backup JSON file<input id="restoreFile" type="file" accept=".json,application/json"></label><button id="restoreButton" class="danger" disabled>Restore backup</button></div></section>
      </div>
    </div>
  </section>
</main>
<script>window.ADMIN_CSRF = <?= json_encode($csrf) ?>;window.ADMIN_API_URL = <?= json_encode(rtrim(route_url('api.endpoint'), '/')) ?>;window.ADMIN_ASSET_PREFIX = <?= json_encode(route_url('site.home')) ?>;</script><script src="admin.js" defer></script>
</body></html>
