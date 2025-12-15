# InfinityFree Deployment Guide

## Quick Start

Deploy your Hospital Submission System to **InfinityFree** (free PHP hosting) while keeping your **Neon PostgreSQL** database.

---

## Step 1: Create InfinityFree Account

1. Go to [InfinityFree](https://infinityfree.com)
2. Sign up for a free account
3. Create a new hosting account
4. Note your subdomain (e.g., `yourhospital.rf.gd`)

---

## Step 2: Configure Database Connection

Edit `database.ini` before uploading:

```ini
[database]
host = "ep-red-hall-a1uesazg-pooler.ap-southeast-1.aws.neon.tech"
port = "5432"
name = "neondb"
user = "neondb_owner"
password = "npg_iwOG4Fq9QvBg"

[admin]
username = "admin"
password = "hospital@2025"
```

> ⚠️ **Change the admin password** before deployment!

---

## Step 3: Upload Files via FTP

### FTP Credentials (from InfinityFree control panel):
- **Host**: `ftpupload.net`
- **Username**: Your InfinityFree username
- **Password**: Your InfinityFree password
- **Directory**: `/htdocs`

### Using FileZilla:
1. Download [FileZilla](https://filezilla-project.org)
2. Connect using credentials above
3. Upload ALL files from `hospital-submission` folder to `/htdocs`

### Files to Upload:
```
/htdocs/
├── api/
│   ├── health.php
│   ├── submit.php
│   └── upload.php
├── assets/
├── uploads/         (must be writable)
├── admin.php
├── auth.php
├── database.ini
├── db_config.php
├── detail.php
├── index.html
├── index.php
├── login.php
├── logout.php
├── submit.php
├── upload.php
└── view.php
```

---

## Step 4: Set Upload Folder Permissions

In InfinityFree control panel or via FTP:
- Set `uploads/` folder permissions to `755` or `777`

---

## Step 5: Test Your Deployment

1. **Home Page**: `https://yourdomain.rf.gd/`
2. **Admin Login**: `https://yourdomain.rf.gd/login.php`
   - Username: `admin`
   - Password: `hospital@2024` (or your custom password)
3. **Admin Dashboard**: `https://yourdomain.rf.gd/admin.php`

---

## Troubleshooting

### Database Connection Error
- InfinityFree blocks outbound connections on free plan
- **Solution**: Upgrade to premium, or use a different host like 000WebHost

### Uploads Not Working
- Check folder permissions for `/uploads`
- InfinityFree may limit file upload size (2MB)

### PostgreSQL Not Supported
- Most free hosts only support MySQL
- **Solution**: Keep using Neon PostgreSQL (external connection)

---

## Alternative Free Hosts (if InfinityFree doesn't work)

| Host | PostgreSQL Support | Notes |
|------|-------------------|-------|
| **Railway.app** | ✅ Native | 500 hours/month free |
| **Render.com** | ✅ Native | Static + Web Services |
| **000WebHost** | ❌ MySQL only | May block external DB |
| **Heroku** | ✅ Paid addon | Free tier discontinued |

---

## Login Credentials

- **Admin URL**: `/login.php`
- **Default Username**: `admin`  
- **Default Password**: `hospital@2024`

**Remember to change the password in `database.ini` before going live!**
