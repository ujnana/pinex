# Publishing Guide - Pinex Package

Panduan lengkap untuk publish dan maintain package Pinex di Packagist.

## Prerequisites

Sebelum memulai, pastikan Anda memiliki:

- [x] Akun GitHub - https://github.com
- [ ] Akun Packagist - https://packagist.org
- [x] Git repository sudah initialized
- [x] Remote origin sudah terhubung ke GitHub

## Step 1: Update Informasi Author

**PENTING**: Sebelum publish, update email Anda di `composer.json`:

```bash
# Edit composer.json dan ganti:
"email": "your-email@example.com"
# Menjadi email valid Anda
```

Kemudian commit:
```bash
git add composer.json
git commit -m "chore: update author email"
git push origin main
```

## Step 2: Create Version Tag

Buat git tag untuk versi 1.0.0:

```bash
git tag -a v1.0.0 -m "Release v1.0.0 - Initial release with Button, Modal, Input, Card, and Table components"
git push origin v1.0.0
```

## Step 3: Submit ke Packagist

### 3.1 Register/Login ke Packagist

1. Buka https://packagist.org
2. Jika belum punya akun, klik **Sign up with GitHub**
3. Login dengan akun GitHub Anda

### 3.2 Submit Package

1. Setelah login, klik tombol **Submit** di navbar
2. Paste URL repository GitHub Anda:
   ```
   https://github.com/ujnana/pinex
   ```
3. Klik **Check** - Packagist akan validasi composer.json
4. Jika valid (✓ hijau muncul), klik **Submit**
5. Package Anda sekarang live di Packagist!

### 3.3 Verify Publication

Cek package Anda di:
```
https://packagist.org/packages/ujnana/pinex
```

Test install di project baru:
```bash
composer require ujnana/pinex
```

## Step 4: Setup Auto-Update (Recommended)

Agar Packagist auto-update saat Anda push ke GitHub:

### 4.1 Get Packagist API Token

1. Di halaman package Packagist, klik **Show API Token**
2. Copy API Token (format: `username:xxxxxxxxxxxx`)

### 4.2 Setup GitHub Webhook

1. Buka GitHub repository: https://github.com/ujnana/pinex
2. Settings → Webhooks → **Add webhook**
3. Isi form:
   - **Payload URL**: `https://packagist.org/api/github?username=YOUR-PACKAGIST-USERNAME`
   - **Content type**: `application/json`
   - **Secret**: Paste API token dari step 4.1
   - **Which events**: Select "Just the push event"
   - **Active**: ✓ centang
4. Klik **Add webhook**

### 4.3 Verify Webhook

Push dummy commit untuk test:
```bash
git commit --allow-empty -m "test: verify Packagist auto-update"
git push origin main
```

Cek di halaman package Packagist, seharusnya "Last updated" berubah otomatis.

## Maintaining Package

### Update Package (Minor/Patch)

Setiap kali ada perubahan:

1. **Update CHANGELOG.md**:
   ```markdown
   ## [1.1.0] - 2025-12-01
   ### Added
   - New Select component
   ```

2. **Commit changes**:
   ```bash
   git add .
   git commit -m "feat: add Select component"
   git push origin main
   ```

3. **Create new tag**:
   ```bash
   git tag -a v1.1.0 -m "Release v1.1.0 - Add Select component"
   git push origin v1.1.0
   ```

4. Packagist akan auto-update (jika webhook sudah diset)

### Version Numbering (SemVer)

Follow Semantic Versioning:

- **v1.0.0** → **v1.0.1** - Patch (bug fixes)
- **v1.0.0** → **v1.1.0** - Minor (new features, backward compatible)
- **v1.0.0** → **v2.0.0** - Major (breaking changes)

### Breaking Changes

Jika ada breaking changes:

1. Update major version (e.g., v2.0.0)
2. Dokumentasikan breaking changes di CHANGELOG.md
3. Buat migration guide untuk users

## Package Statistics

Monitor package Anda:

- **Downloads**: https://packagist.org/packages/ujnana/pinex/stats
- **Dependents**: Siapa saja yang menggunakan package Anda
- **GitHub Stars**: Track di GitHub repository

## Badges untuk README

Tambahkan badges di README.md untuk profesionalitas:

```markdown
[![Latest Version on Packagist](https://img.shields.io/packagist/v/ujnana/pinex.svg?style=flat-square)](https://packagist.org/packages/ujnana/pinex)
[![Total Downloads](https://img.shields.io/packagist/dt/ujnana/pinex.svg?style=flat-square)](https://packagist.org/packages/ujnana/pinex)
[![License](https://img.shields.io/packagist/l/ujnana/pinex.svg?style=flat-square)](https://packagist.org/packages/ujnana/pinex)
```

## Troubleshooting

### Package tidak muncul di search

- Tunggu beberapa menit (indexing)
- Pastikan repository PUBLIC
- Check composer.json valid

### Webhook tidak bekerja

- Verify API token benar
- Check webhook delivery di GitHub Settings → Webhooks
- Re-create webhook jika perlu

### composer require error

- Check minimum PHP version compatibility
- Verify dependencies available
- Run `composer validate` locally

## Resources

- Packagist Documentation: https://packagist.org/about
- Composer Documentation: https://getcomposer.org/doc/
- Semantic Versioning: https://semver.org
- Keep a Changelog: https://keepachangelog.com

---

**Good luck dengan package Pinex Anda! 🚀**
