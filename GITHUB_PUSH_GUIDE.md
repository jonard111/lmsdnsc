# GitHub Push Guide

## Current Status
✅ Git repository initialized
✅ All files committed
✅ Remote URL set to: `https://github.com/jonard111/lmsdnsc.git`

## Authentication Options

You're getting permission denied because Git needs to authenticate as `jonard111`. Here are your options:

### Option 1: Use Personal Access Token (Recommended)

1. **Create a Personal Access Token on GitHub:**
   - Go to: https://github.com/settings/tokens
   - Click "Generate new token" → "Generate new token (classic)"
   - Give it a name (e.g., "LMS Project")
   - Select scopes: Check `repo` (full control of private repositories)
   - Click "Generate token"
   - **Copy the token immediately** (you won't see it again!)

2. **Push using the token:**
   ```bash
   git push origin main
   ```
   When prompted:
   - Username: `jonard111`
   - Password: **Paste your personal access token** (not your GitHub password)

### Option 2: Use GitHub CLI (gh)

If you have GitHub CLI installed:
```bash
gh auth login
git push origin main
```

### Option 3: Use SSH (If you have SSH keys set up)

1. **Change remote to SSH:**
   ```bash
   git remote set-url origin git@github.com:jonard111/lmsdnsc.git
   ```

2. **Push:**
   ```bash
   git push origin main
   ```

### Option 4: Update Git Credentials in Windows

If you're on Windows and have stored credentials for the wrong account:

1. **Open Windows Credential Manager:**
   - Press `Win + R`
   - Type: `control /name Microsoft.CredentialManager`
   - Go to "Windows Credentials"

2. **Remove old GitHub credentials:**
   - Find any entries for `github.com`
   - Remove them

3. **Push again:**
   ```bash
   git push origin main
   ```
   Enter credentials when prompted

## Quick Push Command

After setting up authentication, run:
```bash
git push -u origin main
```

The `-u` flag sets up tracking so future pushes can just use `git push`.

## Troubleshooting

### If you get "Repository not found":
- Make sure the repository exists at: https://github.com/jonard111/lmsdnsc
- Verify you have push access to the repository

### If you get "Permission denied":
- You're authenticated as the wrong GitHub user
- Use one of the authentication methods above

### If you want to check current authentication:
```bash
git config --global user.name
git config --global user.email
```

To update:
```bash
git config --global user.name "jonard111"
git config --global user.email "your-email@example.com"
```






