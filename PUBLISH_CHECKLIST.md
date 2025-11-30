# Quick Publish Checklist

Gunakan checklist ini untuk publish package dengan cepat:

## ✅ Pre-Publish Checklist

- [x] `composer.json` sudah lengkap dengan metadata
- [x] `CHANGELOG.md` sudah dibuat
- [x] `README.md` sudah lengkap dengan dokumentasi
- [x] `LICENSE.md` sudah ada (MIT)
- [x] `.gitattributes` untuk export-ignore
- [x] Git repository initialized
- [x] Remote origin terhubung ke GitHub
- [x] All changes committed

## 🚀 Publishing Steps

### 1. Update Email (WAJIB!)

```bash
# Edit composer.json, ganti email placeholder
nano composer.json  # atau editor favorit Anda
git add composer.json
git commit -m "chore: update author email"
```

### 2. Push ke GitHub

```bash
git push origin main
```

### 3. Create Release Tag

```bash
git tag -a v1.0.0 -m "Release v1.0.0"
git push origin v1.0.0
```

### 4. Submit ke Packagist

1. Login ke https://packagist.org dengan GitHub
2. Klik **Submit**
3. Paste: `https://github.com/ujnana/pinex`
4. Klik **Check** → **Submit**
5. ✅ Done!

### 5. Setup Webhook (Optional tapi Recommended)

Di Packagist:
- Show API Token → Copy

Di GitHub Settings → Webhooks:
- Payload URL: `https://packagist.org/api/github?username=YOUR-USERNAME`
- Content type: `application/json`
- Secret: Paste API token
- Save

## 🎉 Verification

Test install di project lain:

```bash
composer require ujnana/pinex
```

## 📚 Full Documentation

Lihat [PUBLISHING.md](PUBLISHING.md) untuk panduan lengkap dan troubleshooting.
