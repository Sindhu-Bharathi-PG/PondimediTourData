# Hospital Submission System - Railway Deployment

## Quick Deploy to Railway

### Step 1: Push to GitHub

First, push your code to GitHub:

```bash
cd c:\xampp\htdocs\Data_collection_hospitals\hospital-submission
git init
git add .
git commit -m "Initial commit with admin login"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/hospital-submission.git
git push -u origin main
```

### Step 2: Deploy on Railway

1. Go to [railway.app](https://railway.app)
2. Click **"Start a New Project"**
3. Select **"Deploy from GitHub repo"**
4. Authorize Railway to access your GitHub
5. Select your `hospital-submission` repository
6. Railway will auto-detect PHP and start building

### Step 3: Add Environment Variables

In Railway dashboard → Your project → **Variables** tab, add:

| Variable | Value |
|----------|-------|
| `DB_HOST` | `ep-red-hall-a1uesazg-pooler.ap-southeast-1.aws.neon.tech` |
| `DB_PORT` | `5432` |
| `DB_NAME` | `neondb` |
| `DB_USER` | `neondb_owner` |
| `DB_PASSWORD` | `npg_iwOG4Fq9QvBg` |
| `ADMIN_USER` | `admin` |
| `ADMIN_PASS` | `hospital@2025` |

### Step 4: Generate Domain

1. Go to **Settings** tab
2. Click **Generate Domain**
3. Your app will be live at `https://your-app.up.railway.app`

---

## Test Your Deployment

- **Home Page**: `https://your-app.up.railway.app/`
- **Admin Login**: `https://your-app.up.railway.app/login.php`
- **Credentials**: `admin` / `hospital@2025`

---

## Troubleshooting

### Build Fails
- Check that `nixpacks.toml` is in the root directory
- Verify PHP extensions are correctly specified

### Database Connection Error
- Double-check environment variables in Railway
- Ensure Neon database is accessible (not paused)

### Image Uploads Not Working
- Railway has ephemeral storage; uploads won't persist across deploys
- For persistent storage, use Cloudinary or Railway Volumes (paid)

---

## Railway Free Tier Limits

- **500 hours/month** execution time
- **1GB RAM** per service
- **100GB bandwidth** per month

This is plenty for a hospital submission system!
