# Claude Code rules for this repo

## Token efficiency
1. Work silently. No narration or explanation between tool calls.
2. Final reply only: the main result or output, then status in at most 3 short lines (done / failed / needs me).
3. Speak up mid-task only for an error, a blocker, or a decision that needs me.
4. When running commands, print only what matters (quiet flags, tail, grep). Never dump long logs or whole files.
5. Read only the files you need, and only the relevant parts.
6. If a step repeats and can be a script, make it a script that prints a one-line status, then run that.
7. Don't re-read files already read in this chat unless they changed.
8. Exception: any handoff, save, or compaction-reminder rules in this project's own instructions still apply and override rules 1-3.
