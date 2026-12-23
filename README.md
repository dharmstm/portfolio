# Dharmendra Kumar | Cybersecurity Portfolio

Professional portfolio for **Dharmendra Kumar (dharmstm)**, an eJPT v2 certified cybersecurity professional focused on penetration testing, vulnerability research, web application security, and responsible disclosure.

[![Live Portfolio](https://img.shields.io/badge/Live-Portfolio-00d9c0?style=for-the-badge)](https://dharmstm.github.io/portfolio/)
[![GitHub](https://img.shields.io/badge/GitHub-dharmstm-111827?style=for-the-badge&logo=github)](https://github.com/dharmstm)
[![TryHackMe](https://img.shields.io/badge/TryHackMe-dharmstm-b91c1c?style=for-the-badge&logo=tryhackme)](https://tryhackme.com/p/dharmstm)

## Overview

This repository contains a responsive, static cybersecurity portfolio. It presents professional services, security projects, vulnerability research, CVE writeups, technical blog articles, certifications, responsible-disclosure work, and contact information in a single deployable website.

The site is intentionally implemented without a server-side runtime or database. It can be hosted directly from GitHub Pages or any static web server.

## Key Capabilities

- Responsive dark cybersecurity-themed interface
- Homepage sections for profile, services, projects, research, and contact
- Dedicated service pages for web, network, API, mobile, cloud, IoT, VAPT, source-code review, consultation, and security training
- Searchable and filterable vulnerability research catalog
- Individual CVE research pages with technical analysis, impact, remediation, references, and disclosure context
- Dedicated cybersecurity blog with a consistent article layout
- Clean directory-based URLs using `index.html` inside each page directory
- Downloadable resume asset
- Accessible navigation, semantic HTML, responsive mobile menu, and back-to-top controls
- SEO metadata, canonical URLs, Open Graph metadata, Twitter metadata, `robots.txt`, and `sitemap.xml`

## Repository Structure

```text
portfolio/
├── index.html                    # Main portfolio landing page
├── blog/
│   ├── index.html                # Blog listing
│   └── <article>/index.html      # Individual blog article
├── research/
│   ├── index.html                # Research catalog and filters
│   ├── research.js               # Research search, filtering, and sorting
│   └── <cve-id>/index.html       # Individual CVE research page
├── services/
│   └── <service>/index.html      # Individual security service page
├── css/                          # Shared, research, blog, and service styles
├── js/                           # Shared site and blog JavaScript
├── Images/                       # Logos, illustrations, project media, and research covers
├── sitemap.xml                   # Search-engine sitemap
├── robots.txt                    # Crawler directives
└── _config.yml                   # GitHub Pages configuration
```

## Site Routes

The website uses clean, directory-based routes instead of exposing `.html` filenames:

| Area | Route |
| --- | --- |
| Portfolio | `/portfolio/` |
| Blog listing | `/portfolio/blog/` |
| Research catalog | `/portfolio/research/` |
| Blog article | `/portfolio/blog/<article>/` |
| CVE writeup | `/portfolio/research/<cve-id>/` |
| Service page | `/portfolio/services/<service>/` |

Each detail route contains an `index.html` entry point so it works on GitHub Pages and standard static web servers.

## Security Services

The portfolio currently presents ten distinct service areas:

1. Web Application Penetration Testing
2. Network Penetration Testing
3. API Security Testing
4. Mobile Application Security
5. Vulnerability Assessment and Penetration Testing (VAPT)
6. Cloud Security Assessment
7. IoT Security Testing
8. Secure Source Code Review
9. Cybersecurity Consultation
10. Security Awareness Training

VAPT is positioned as the broad assessment offering. The remaining services focus on specific technologies, attack surfaces, or security outcomes.

## Research and Technical Content

The research section documents vulnerability analysis and responsible-disclosure work. Individual research pages are structured to provide:

- Executive summary
- Affected application and version information
- Vulnerability classification and CWE context
- CVSS information where verified
- Root-cause analysis
- Safe technical validation guidance
- Security impact
- Remediation and mitigation recommendations
- Disclosure timeline
- External references and related research

The Blog section contains practical security content covering penetration-testing methodology, secure development, threat intelligence, and ethical hacking.

## Featured Projects

### SurfaceHunter — Bug Bounty Recon Automation Framework

An automation framework for authorized reconnaissance workflows, including subdomain enumeration, directory discovery, endpoint discovery, technology fingerprinting, and structured reporting.

Project: [SurfaceHunter](https://dharmstm.github.io/SurfaceHunter/)

### Real-Time IoT Security Monitoring Dashboard

A monitoring concept for identifying suspicious activity, unauthorized access attempts, and anomalous traffic behavior in IoT environments using Python-based security tooling.

### Web Application Vulnerability Scanner

An automation-focused project for identifying common web security weaknesses such as injection risks, cross-site scripting, insecure configurations, and information-disclosure conditions.

## Technology Stack

### Frontend

- HTML5 with semantic page structure
- CSS3 with responsive layouts, animations, grid, and glassmorphism components
- Vanilla JavaScript for navigation, counters, filters, sorting, and UI interactions

### Security and Research Tooling

- Burp Suite
- OWASP ZAP
- Nmap
- Metasploit
- Gobuster
- Nikto
- Wireshark
- OWASP Top 10
- OWASP API Security Top 10
- MITRE ATT&CK

### Programming and Platforms

- Python
- Bash
- JavaScript
- Linux and Kali Linux
- Windows
- Git and GitHub Pages

## Local Development

This is a static website and does not require a package manager or backend service.

### Option 1: Open directly

Open `index.html` in a browser. Some browser security policies may limit local navigation or asset loading, so a local HTTP server is recommended for complete testing.

### Option 2: Use Apache/XAMPP

Place the repository inside the Apache document root and open:

```text
http://localhost/portfolio/
```

### Option 3: Use any static HTTP server

Serve the repository root on a local HTTP port and open the displayed local URL. Verify that the homepage, Blog, Research, and Service directory routes return successfully.

Before deployment, verify:

- Homepage loads correctly
- Blog and research directory routes return `200 OK`
- Service routes load their CSS, JavaScript, and image assets
- Research filters and sorting work
- Resume download works
- Mobile navigation opens and closes correctly
- No internal links point to removed `.html` routes

## Deployment

The repository is configured for GitHub Pages deployment from the `main` branch.

Live website: [dharmstm.github.io/portfolio](https://dharmstm.github.io/portfolio/)

To publish updates:

```bash
git add .
git commit -m "Describe the update"
git push origin main
```

After pushing, GitHub Pages may take a short time to rebuild and publish the latest commit.

## Responsible Use

All security content and tooling references in this repository are intended for authorized testing, defensive validation, education, and responsible vulnerability disclosure only.

- Test only assets that are explicitly in scope.
- Obtain written authorization before performing security testing.
- Avoid accessing, modifying, or retaining data that is not required for validation.
- Use isolated test environments where possible.
- Follow the target organization's rules of engagement and disclosure policy.

## Professional Profile

- **Name:** Dharmendra Kumar
- **Handle:** dharmstm
- **Focus:** Penetration Testing, VAPT, Web Application Security, API Security, Vulnerability Research
- **Certification:** eJPT v2
- **Portfolio:** [dharmstm.github.io/portfolio](https://dharmstm.github.io/portfolio/)
- **GitHub:** [github.com/dharmstm](https://github.com/dharmstm)
- **LinkedIn:** [linkedin.com/in/dharmstm](https://linkedin.com/in/dharmstm)
- **TryHackMe:** [tryhackme.com/p/dharmstm](https://tryhackme.com/p/dharmstm)
- **X:** [x.com/dharmstm](https://x.com/dharmstm)

## License and Content Notice

The source code and original website content in this repository are personal portfolio materials. Security research references, vulnerability identifiers, third-party logos, and external project links remain subject to their respective owners, licenses, and disclosure terms.
