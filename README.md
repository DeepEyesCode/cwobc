# Cyber Warfare Operator Basic Course (CWOBC)

A five-day, hands-on offensive-security course from Deep Eyes Applications Group.
Students work a complete web-application attack chain (reconnaissance through
privilege escalation to root) against this self-contained, vulnerable-by-design
range, the **Operator Training Range (OTR)**, capturing **six flags**. Ships with 23
instructor-ready slide decks, a live-fire exercise (LFX) mode, and instructor and
student workbooks.

**Proprietary and confidential.** © 2026 Deep Eyes, LLC. Internal training use by the
Deep Eyes Applications Group only; not licensed for distribution outside Deep Eyes,
LLC. See [LICENSE](LICENSE).

## Security and handling

This range is deliberately vulnerable. It ships real SQL injection, an uploadable web
shell, and a SUID privilege-escalation path, by design, so operators can practice
against them. The escalation path is a planted setuid-root helper installed as
`/bin/bahs`, built from `range/target/src/suid-helper.c`. It only elevates and drops
a shell.

**Run it only on an isolated host or lab network.** Never expose the range, its
published ports (80, 8080, 2201+) or a console box to a production network or the
internet.

Keep the repository private. `range/range.conf` holds real lab passwords and flag values so
instructors can stand the range up without hunting for them; they are throwaway lab
values and must never be reused anywhere else.

## What it teaches (6 objectives, one host)

1. **Reconnaissance**: page source, response headers, the alternate service on :8080 (flag 1)
2. **Web enumeration**: hidden `/administrator/` panel discovery (flag 2)
3. **SQL injection**: discovery + sqlmap extraction of the admin record (flag 3)
4. **Password cracking and access**: crack the admin MD5, log in (flag 4)
5. **Foothold**: unrestricted file upload → web shell → user flag (flag 5)
6. **Privilege escalation**: SUID privesc → root flag (flag 6)

Optional, no flag: a **defender reflection** in which students find their own
footprints in the host's logs, separate them from a seeded earlier intrusion, and map
their six steps to MITRE ATT&CK.

## Requirements

- macOS (Apple Silicon or Intel), Linux, or Windows via WSL2 (`setup.sh` is a bash script)
- A Docker engine with Compose v2 ([Docker Desktop](https://www.docker.com/products/docker-desktop/), [OrbStack](https://orbstack.dev/) or [Colima](https://github.com/abiosoft/colima)) up and running (`docker info` succeeds)
- Internet access for the first build

## Quick start

```bash
chmod +x setup.sh     # first time only: the executable bit rarely survives a download
./setup.sh            # TRAINING range + one console box
./setup.sh N          # TRAINING range + N SSH console boxes (one per student)
./setup.sh lfx        # LFX (live-fire) range + one console box
./setup.sh check      # verify the range: infrastructure + the full student path
./setup.sh reset      # tear down, then rebuild whichever profile was live
./setup.sh down       # tear down everything
```

**Check the hidden files came with you.** `.gitignore` and `.gitattributes` are tracked
deliberately and are hidden, so a ZIP download or a browser upload can silently drop
them. `ls -la` before your first run. The range's own settings live in the visible
`range/range.conf` for exactly this reason; the launcher refuses to start without it.

Targets: bookstore at http://localhost:80, admin host and panel at http://localhost:8080
and http://localhost:8080/administrator/. **Ports in use?** Change `WEB1_PORT` /
`WEB2_PORT` in `range/range.conf`. The launcher and the readiness probe both read them
from there.

**Every launch verifies the range before it prints the student login table**, so
credentials are never handed out for a range nobody can win. `./setup.sh check` runs
the same verification on demand. Two layers:

- **Infrastructure** (22 assertions): containers up, every flag actually *injected* rather than merely present, the SUID bit set, root.txt locked, the console toolset installed.
- **The student path** (17 assertions): end-to-end, from the console box against `target`, using the exact commands the course gives students. It recovers flag 1 from the page source, `nmap` the second service, read flag 2 off the panel, break `detail.php?id=1'`, log in with the cracked password, upload a web shell through Add Book, find it from the book's broken image, run a command as `www-data`, and pipe through `/bin/bahs` to root.

Infrastructure checks prove the range is *assembled*; only the student path proves it
is *winnable*.

A full run takes a few minutes: dirsearch, sqlmap and hashcat are doing real work. It
cleans up after itself, removing the probe's uploaded shell and its catalog entry.

<details>
<summary>Equivalent raw <code>docker compose</code> commands</summary>

These bring up the **base stack only**: no console box and no verification. Students
cannot reach the target as `target` from one of these; use `./setup.sh` for a usable
range.

`range.conf` is not named `.env`, so Compose does not read it on its own. Every
command below has to pass `--env-file range.conf`; without it Compose substitutes
blank strings and the range comes up with no flags and no database password.

```bash
cd range
docker compose --env-file range.conf up -d --build                                                  # TRAINING
docker compose --env-file range.conf -f docker-compose.yml -f docker-compose.lfx.yml up -d --build --force-recreate   # LFX
docker compose --env-file range.conf -f docker-compose.yml -f docker-compose.lfx.yml down           # tear down
```
</details>

## Architecture (native arm64/amd64)

| Container | Base image | Exposed to host | Role |
|-----------|-----------|-----------------|------|
| `target` | `debian:bookworm-slim` | `80`, `8080` | Apache + PHP + MariaDB. Bookstore (SQLi), admin panel (file upload), SUID privesc. Flags 1–6. |
| `console` | `debian:bookworm-slim` | `2201+` (SSH) | The box students SSH into instead of installing Kali: one per student, preloaded with `nmap`, `curl`, `dirsearch`, `sqlmap`, `hashcat` (with pocl, so it has a compute backend), `nc`, `python3`, both wordlists and LinPEAS. Shares a Docker network with the target, so the target resolves as `target` and reverse shells work with no client-side setup. |

There is no `platform:` pin, so images build **natively** on Apple Silicon (arm64) and
Intel (amd64); the privilege-escalation helper is compiled from source at build time
for the host architecture.

Every external build input is **pinned** (dirsearch tag, LinPEAS release, SecLists
commit) so rebuilds are reproducible, but the build still downloads them. **Build and
`check` before traveling to a field site**; if the site has no connectivity, carry the
images with `docker save`. Full field procedure is in the Instructor Workbook §10 and §13.

## Training vs LFX

Both profiles run the **same vulnerabilities and the same solution steps**; only the
recovered flag strings differ. Flags are injected from environment variables at
container start, so switching profiles never requires editing source.

- **Training** values live in `range/range.conf` (format `OTR-N{hash}`).
- **LFX** values live in `range/docker-compose.lfx.yml` (recovered-intel artifacts: grid references, callsigns, credentials and a launch authorization).

## Course documents

| File | Audience | Purpose |
|------|----------|---------|
| [docs/Course Overview.html](<docs/Course Overview.html>) | All | Program of Instruction: schedule, lessons, Day 5 field exercise, course requirements |
| [docs/Instructor Workbook.html](<docs/Instructor Workbook.html>) | Instructors | Range map, solution walkthrough, hints, verification, console-box setup, Day-1 law gate, planning times, framework crosswalk, live-fire and AAR |
| [docs/Student Workbook.html](<docs/Student Workbook.html>) | Students | ROE acknowledgment, objectives, quick reference, per-objective capture sheets, operator-report template, LFX mission card |
| [docs/CWOBC Third-Party Review Checklist.html](<docs/CWOBC Third-Party Review Checklist.html>) | Reviewers | Five-day independent review instrument: document review plus hands-on range validation, with severity-tagged findings capture and export |
| [slides/](slides/) | Instructors | 23 module decks, numbered *day.period* |

Each document is a self-contained `.html`: open it in any browser, print it, or read it offline. No other files are needed.
`docs/media/` holds the diagrams the documents inline, including the student variant of
the attack chain, plus the Deep Eyes brand sheet, the logos and the course poster. Nothing in the range depends on it.

## Troubleshooting

- **Port 80/8080 already in use** → change `WEB1_PORT` / `WEB2_PORT` in `range/range.conf`.
- **Need a clean database** → `./setup.sh reset` (the DB is ephemeral and reseeds on a fresh start).
- **Permission denied talking to Docker** → make sure your Docker engine is running (`docker info`).
- **`./setup.sh check` fails on the console box** → rebuild it; the image build needs the internet.
