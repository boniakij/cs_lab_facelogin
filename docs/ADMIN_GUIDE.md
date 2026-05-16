# Administrator Guide: Security Awareness Training Lab

This guide is for trainers and system administrators responsible for deploying the lab and monitoring results.

## 🛠️ Deployment

The lab is fully containerized. To deploy:

```bash
docker run -d -p 8080:8080 --name fake-login-lab boniyeamin/fake-login-lab
```

## 📊 Monitoring Results

Access the **Admin Dashboard** at `http://localhost:8080/admin`.
- **Default Password**: `admin123` (Change this in `index.php` for production-like environments).

### Understanding the Dashboard
- **Total Attempts**: Cumulative count of all interactions.
- **Status 'Captured'**: User entered both a username and a password.
- **Status 'Partial'**: User entered a username (email) but stopped before the password.
- **Metadata**: Review the IP Address and User Agent to identify different student workstations.

## 🎓 Leading a Review Session

1. **Review Attempts**: Use the dashboard to see which students fell for the simulation.
2. **Education Resources**: Click the "Phishing Education Resources" card at the bottom of the dashboard.
3. **Discussion Topics**:
   - Talk about **Credential Harvesting** and how it works.
   - Explain **Domain Spoofing** and show them the `localhost` URL vs `google.com`.
   - Discuss why **HTTPS** isn't a guarantee of safety.

## 🧹 Maintenance
The database is internal to the container. Restarting the container will clear all captured data unless you configure a persistent volume for `/var/lib/mysql`.
