<h1>Creative2 To-Do — Laravel × Vue Demo</h1>
<p>A small, polished to-do app built for Creative2. Clean CRUD, simple UX (animations, dropdown actions, popup modals), and a modern stack: <strong>Laravel + Inertia (Vue + TS) + Tailwind + Postgres + Vite</strong>.</p>

<h2>Features</h2>
<ul>
  <li>Add, edit, delete tasks (per-user)</li>
  <li>Mark done with a quick animation</li>
  <li>To-Do &amp; Completed sections with scroll</li>
  <li>Actions menu (⋮) per item → Edit / Delete</li>
  <li>Long task titles are truncated (hover for full text)</li>
  <li>Auth via Laravel Breeze; users see only their own tasks</li>
</ul>

<h2>Tech Stack</h2>
<ul>
  <li><strong>Backend:</strong> Laravel 11, Eloquent, Breeze, Inertia</li>
  <li><strong>Frontend:</strong> Vue 3 (TypeScript), TailwindCSS (+ <code>@tailwindcss/line-clamp</code>), Heroicons</li>
  <li><strong>DB:</strong> PostgreSQL</li>
  <li><strong>Build:</strong> Vite</li>
</ul>

<h2>Getting Started</h2>

<h3>Prerequisites</h3>
<ul>
  <li>PHP ≥ 8.2, Composer</li>
  <li>Node ≥ 18, npm</li>
  <li>PostgreSQL ≥ 13</li>
</ul>

<h3>Install</h3>
<pre><code class="language-bash">git clone &lt;this-repo&gt;
cd &lt;repo&gt;
cp .env.example .env
composer install
php artisan key:generate
npm ci
</code></pre>

<h3>Configure DB</h3>
<p>Update <code>.env</code>:</p>
<pre><code class="language-dotenv">DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=creative2_todo
DB_USERNAME=root
DB_PASSWORD=secret
</code></pre>
<p>Create DB/role (example):</p>
<pre><code class="language-bash">psql -d postgres -c "CREATE ROLE creative2_todo LOGIN PASSWORD 'secret';"
psql -d postgres -c "CREATE DATABASE creative2_todo OWNER root;"
</code></pre>

<h3>Migrate &amp; Run</h3>
<pre><code class="language-bash">php artisan migrate
npm run dev     # Vite
php artisan serve
# open http://127.0.0.1:8000
</code></pre>

<h2>Development Notes</h2>
<ul>
  <li>Register as a new user on /register</li>
  <li>Main page: <code>resources/js/Pages/Dashboard.vue</code></li>
  <li>Reusable UI: <code>resources/js/Components/</code></li>
  <li>Animations: <code>resources/css/app.css</code> (<code>pop-in</code>, <code>strike-sweep</code>)</li>
  <li>Lists are capped with <code>max-h-[21rem] overflow-y-auto</code></li>
  <li>Long titles: <code>line-clamp-2</code> + native tooltip</li>
</ul>

<h2>Notes</h2>
<ul>
  <li>If npm shows a Vite/plugin mismatch, use a compatible pair (e.g., <code>@vitejs/plugin-vue@^6</code> with Vite 6/7).</li>
</ul>

<hr />
<p><em>Built by Brendan for Creative2.</em></p>
