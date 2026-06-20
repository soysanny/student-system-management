# Student Management System — End-to-End DevOps Pipeline

```
GitHub → GitHub Actions → Docker Image → Docker Hub → Kubernetes (Minikube) → Cloudflare Tunnel → student.yourdomain.xyz
```

Everything in this repo is ready to go — you mainly need to swap in your own
Docker Hub username and domain, then run the commands below in order.

---

## Phase 0 — Local sanity check (before touching Docker/K8s at all)

Make sure the app itself works first.

```bash
cd student-management-system
docker compose up -d --build
```

Open **http://localhost:8080** — you should see two sample students and be
able to add / edit / delete. If MySQL isn't ready yet on first boot, wait
~10 seconds and refresh (the healthcheck handles this on subsequent runs).

```bash
docker compose down       # stop everything when you're done testing
```

---

## Phase 1 — Push to GitHub

```bash
git init
git add .
git commit -m "Initial commit: Student Management System"
git branch -M main
git remote add origin https://github.com/<your-username>/student-management-system.git
git push -u origin main
```

---

## Phase 2 — Docker Hub account + secrets

1. Create a free account at hub.docker.com if you don't have one.
2. Create an **Access Token**: Account Settings → Security → New Access Token.
3. In your GitHub repo: Settings → Secrets and variables → Actions → New repository secret.
   Add two secrets:
   - `DOCKERHUB_USERNAME` → your Docker Hub username
   - `DOCKERHUB_TOKEN` → the access token you just generated

That's it — the workflow in `.github/workflows/docker.yml` is already wired
to use these.

---

## Phase 3 — Let CI/CD build and push the image

Any push to `main` now automatically triggers GitHub Actions to:

```
Push Code → Build Docker Image → Push to Docker Hub (tags: latest + commit SHA)
```

Watch it run under the **Actions** tab of your repo. Once it's green, confirm
the image exists:

```bash
docker pull <your-dockerhub-username>/student-app:latest
```

---

## Phase 4 — Start Minikube

```bash
minikube start
kubectl get nodes        # confirm the cluster is up
```

---

## Phase 5 — Update the image name, then deploy to Kubernetes

Open `k8s/php-deployment.yaml` and replace `yourname/student-app:latest`
with your actual Docker Hub image, e.g. `sannylee/student-app:latest`.

```bash
kubectl apply -f k8s/secret.yaml
kubectl apply -f k8s/mysql-init-configmap.yaml
kubectl apply -f k8s/mysql-deployment.yaml
kubectl apply -f k8s/php-deployment.yaml
kubectl apply -f k8s/php-service.yaml
```

Verify everything is running:

```bash
kubectl get pods
kubectl get deployment
kubectl get svc
```

You should see `student-service` listed as `NodePort` with something like
`80:30080/TCP`.

Quick local test before bringing in Cloudflare:

```bash
minikube service student-service --url
```

Open the URL it prints — you should see the same app, now running in Kubernetes.

---

## Phase 6 — Domain + Cloudflare setup

1. Buy a cheap domain (Namecheap or Cloudflare Registrar) — e.g. `student-demo.xyz`.
2. Add the domain to your [Cloudflare dashboard](https://dash.cloudflare.com).
3. Cloudflare gives you two nameservers — set those at your domain registrar.
4. Wait for the status to flip to "Active" in Cloudflare (can take a few
   minutes to a few hours).

---

## Phase 7 — Create the Named Tunnel

```bash
cloudflared tunnel login
cloudflared tunnel create student-app
```

This prints a **Tunnel ID** and saves credentials to `~/.cloudflared/<tunnel-id>.json`.

Route your subdomain to the tunnel:

```bash
cloudflared tunnel route dns student-app student.student-demo.xyz
```

Copy `cloudflared/config.yml.example` to `~/.cloudflared/config.yml` and fill in:
- your real `tunnel` ID
- the real path to your `credentials-file`
- your real hostname

Since Minikube usually runs the NodePort on the Minikube VM's IP rather than
literally `localhost`, first get that IP:

```bash
minikube ip
```

Then point the tunnel's `service:` line at `http://<minikube-ip>:30080`
instead of `http://localhost:30080` (only relevant if cloudflared is running
*outside* the Minikube VM, which is the normal setup).

---

## Phase 8 — Run the tunnel

```bash
cloudflared tunnel run student-app
```

Now **https://student.student-demo.xyz** opens your Student Management
System, over HTTPS, from anywhere — your laptop, your phone, a friend's
laptop.

---

## Demo-day checklist

| What to show | Command |
|---|---|
| App works (CRUD) | open the public URL, add/edit/delete a student |
| Docker | `docker ps`, `docker images` |
| CI/CD | GitHub → Actions tab, show the green run |
| Kubernetes | `kubectl get pods`, `kubectl get deployment`, `kubectl get svc` |
| Public domain + HTTPS | open `https://student.student-demo.xyz` from your phone |

---

## Repo structure

```
student-management-system/
├── app/                          PHP application
│   ├── index.php
│   ├── add.php
│   ├── edit.php
│   ├── delete.php
│   ├── db.php
│   ├── style.css
│   └── init.sql
├── Dockerfile
├── docker-compose.yml            local dev only
├── .github/workflows/docker.yml  CI/CD → Docker Hub
├── k8s/
│   ├── secret.yaml
│   ├── mysql-init-configmap.yaml
│   ├── mysql-deployment.yaml
│   ├── php-deployment.yaml
│   └── php-service.yaml
└── cloudflared/
    └── config.yml.example
```
