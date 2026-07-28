/*
 * Riverside Public Library range - Objective 6 privilege-escalation target.
 *
 * A deliberately planted setuid-root helper: when executed it elevates to root
 * and drops a shell. The Objective 6 task is to find the odd SUID binary in
 * /bin, run it, and read the root flag. Built at image-build time and
 * installed setuid-root as /bin/bahs - a name close enough to /bin/bash to be
 * easy to miss and satisfying to spot.
 *
 * It takes no arguments and reads commands on stdin, so `bahs -c 'id'` does
 * nothing. Through a plain web shell, pipe instead: `echo id | /bin/bahs`.
 * The walkthrough still upgrades to a reverse shell first, because that is
 * what LinPEAS needs.
 *
 * setgid(0) must run before setuid(0) - reversed, the process can no longer
 * drop the group and bash refuses the elevated shell. Do not reorder.
 */
#include <unistd.h>

int main(void)
{
    setgid(0);
    setuid(0);
    execl("/bin/bash", "bash", (char *)0);
    return 0;
}
