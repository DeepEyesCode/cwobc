#!/bin/sh
# Create the student account from env (defaults: student/student), then run sshd.
set -e

: "${STUDENT_USER:=student}"
: "${STUDENT_PASS:=student}"

# Generate SSH host keys on first boot.
ssh-keygen -A >/dev/null 2>&1 || true

# Create / update the student account.
if ! id "$STUDENT_USER" >/dev/null 2>&1; then
  useradd -m -s /bin/bash "$STUDENT_USER"
  # Passwordless sudo - this is a throwaway training box on a closed network.
  echo "$STUDENT_USER ALL=(ALL) NOPASSWD:ALL" > /etc/sudoers.d/90-student
  chmod 440 /etc/sudoers.d/90-student
fi
echo "${STUDENT_USER}:${STUDENT_PASS}" | chpasswd

echo "[console] ready - user '${STUDENT_USER}', sshd on :22"
exec /usr/sbin/sshd -D -e
