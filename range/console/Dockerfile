# Operator Training Range (OTR) - console (student SSH box)
# A slim Debian image with exactly the tools the course uses, plus an SSH
# server. Students SSH in instead of installing Kali. CLI only.
#
# Build:  docker build -t otr/console:latest console
# (the ./setup.sh launcher does this for you)
#
# The three inputs that move fastest are PINNED below: the dirsearch tag, the
# LinPEAS release and the SecLists commit. Do not replace a pin with `master`
# or `latest`: this image is rebuilt at a field site the morning of the
# live-fire, and an upstream change on the day is an exercise-stopper. The
# base image, the apt set and the pip requirements are NOT pinned and can
# still drift, which is the other reason to build and test this image BEFORE
# you travel. The build needs working internet.
FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive

# Pinned upstreams (bump deliberately, then re-run ./setup.sh check)
ARG DIRSEARCH_TAG=v0.4.4
ARG LINPEAS_RELEASE=20260715-81d3c7f8
ARG SECLISTS_REF=190c6f7bd58c847ceadfe57d9853592737f059e8

# --- Course toolset (matches the Instructor Workbook appendix) ---
# pocl-opencl-icd + ocl-icd-libopencl1 are NOT optional. hashcat needs an
# OpenCL/CUDA/HIP/Metal backend and a container has no GPU passthrough, so
# without a CPU OpenCL runtime and its ICD loader it reports "No OpenCL,
# Metal, HIP or CUDA installation found" and Objective 4 cannot be completed.
# Together they cost ~200 MB (pocl pulls LLVM). Do not drop them to slim the
# image. `clinfo` is here to diagnose it when it does go wrong.
#
# pocl enumerates CPUs through hwloc and the buildkit sandbox restricts /proc
# and /sys, so a build-time device probe can report no device on an image that
# works correctly at run time. `./setup.sh check` asserts the device at runtime.
RUN apt-get update && apt-get install -y --no-install-recommends \
      openssh-server sudo ca-certificates \
      nmap sqlmap hashcat pocl-opencl-icd ocl-icd-libopencl1 clinfo netcat-openbsd \
      curl wget git python3 python3-pip \
      iproute2 iputils-ping dnsutils \
      less vim-tiny tmux procps \
    && rm -rf /var/lib/apt/lists/*

# --- Content-discovery tool. dirsearch is pure Python and architecture-
#     independent, but it has third-party dependencies: without the pip step
#     below it dies on `ModuleNotFoundError: requests` and Objective 2 cannot
#     be run. --break-system-packages is required on bookworm (PEP 668). ---
RUN git clone --depth 1 --branch "${DIRSEARCH_TAG}" \
      https://github.com/maurosoria/dirsearch /opt/dirsearch \
    && pip3 install --no-cache-dir --break-system-packages \
      -r /opt/dirsearch/requirements.txt \
    && printf '#!/bin/sh\nexec python3 /opt/dirsearch/dirsearch.py "$@"\n' > /usr/local/bin/dirsearch \
    && chmod +x /usr/local/bin/dirsearch \
    && dirsearch --version

# --- Wordlists (kept lean: just the two the course needs) ---
RUN mkdir -p /usr/share/wordlists \
    && wget -qO /tmp/rockyou.tgz \
       "https://raw.githubusercontent.com/danielmiessler/SecLists/${SECLISTS_REF}/Passwords/Leaked-Databases/rockyou.txt.tar.gz" \
    && tar -xzf /tmp/rockyou.tgz -C /usr/share/wordlists/ \
    && rm -f /tmp/rockyou.tgz \
    && wget -qO /usr/share/wordlists/common.txt \
       "https://raw.githubusercontent.com/danielmiessler/SecLists/${SECLISTS_REF}/Discovery/Web-Content/common.txt" \
    # Fail the build now, not mid-lab, if either lab-critical entry is missing.
    && grep -qx 'P@ssw0rd!'  /usr/share/wordlists/rockyou.txt \
    && grep -qx 'administrator' /usr/share/wordlists/common.txt

# --- LinPEAS staged for the privilege-escalation lab (serve it to the target) ---
RUN wget -qO /opt/linpeas.sh \
      "https://github.com/peass-ng/PEASS-ng/releases/download/${LINPEAS_RELEASE}/linpeas.sh" \
    && chmod +r /opt/linpeas.sh

# --- SSH: allow password auth (closed training range) ---
RUN sed -i 's/^#\?PasswordAuthentication.*/PasswordAuthentication yes/' /etc/ssh/sshd_config \
    && mkdir -p /run/sshd

COPY motd /etc/motd
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 22
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
