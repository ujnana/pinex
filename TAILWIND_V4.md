# Tailwind CSS v4 Migration Guide

This guide helps you migrate from Tailwind CSS v3 to v4 when using Pinex components.

## Key Changes in Tailwind v4

Tailwind CSS v4 introduces several major changes:

1. **CSS-based Configuration** - Config is now in CSS instead of JavaScript
2. **Slash Notation** - Opacity now uses `/` instead of separate utilities (e.g., `bg-black/50` instead of `bg-black bg-opacity-50`)
3. **New @import** - Use `@import "tailwindcss"` instead of `@tailwind` directives
4. **@source Directive** - New way to specify content paths

## Setup Tailwind v4 with Pinex

### 1. Install Tailwind CSS v4

```bash
npm install tailwindcss@next @tailwindcss/vite@next
```

### 2. Update Your CSS File

Replace your old `app.css`:

```css
/* Before (Tailwind v3) */
@tailwind base;
@tailwind components;
@tailwind utilities;
```

With new v4 syntax:

```css
/* After (Tailwind v4) */
@import "tailwindcss";

/* Include Pinex components */
@source "../../vendor/ujnana/pinex/src/Views";

/* Your custom styles */
```

### 3. Update Vite Config (Optional)

If using Vite, update `vite.config.js`:

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

### 4. Remove Old Config (Optional)

Tailwind v4 doesn't require `tailwind.config.js` anymore. You can:
- Delete it completely, OR
- Keep it for custom configuration (still supported)

## Pinex Compatibility

All Pinex components are **fully compatible** with Tailwind CSS v4:

✅ Updated opacity syntax to slash notation  
✅ All utility classes work with v4  
✅ No breaking changes in component usage  
✅ Config-based styling still works via `config/pinex.php`

## Component Class Updates

Pinex v1.0.0 has been updated with v4-compatible classes:

| Old (v3) | New (v4) | Status |
|----------|----------|--------|
| `bg-black bg-opacity-50` | `bg-black/50` | ✅ Updated |
| `bg-gray-50/50` | `bg-gray-50/50` | ✅ Already compatible |
| `hover:bg-gray-50/50` | `hover:bg-gray-50/50` | ✅ Already compatible |

## Testing Your Setup

After migration, test with a simple component:

```blade
<livewire:pinex.button variant="primary">
    Test Button
</livewire:pinex.button>
```

If styled correctly, you're all set! 🎉

## Troubleshooting

### Styles not applying?

1. Clear Vite/Laravel cache:
   ```bash
   php artisan view:clear
   npm run build
   ```

2. Verify `@source` path is correct in CSS

3. Check browser console for CSS errors

### Using Tailwind v3?

Pinex still supports Tailwind v3! Use traditional config:

```javascript
// tailwind.config.js
export default {
  content: [
    './resources/**/*.blade.php',
    './vendor/ujnana/pinex/src/Views/**/*.blade.php',
  ],
}
```

## Resources

- [Tailwind CSS v4 Docs](https://tailwindcss.com/docs)
- [Tailwind v4 Upgrade Guide](https://tailwindcss.com/docs/upgrade-guide)
- [Pinex Documentation](https://github.com/ujnana/pinex)

---

Need help? Open an issue on [GitHub](https://github.com/ujnana/pinex/issues)!
