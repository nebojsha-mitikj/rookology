---
name: git-message
description: Suggest a short git commit message for the staged changes, without committing.
disable-model-invocation: true
allowed-tools: Bash(git branch --show-current), Bash(git diff --cached *)
---

# Git message

Branch: !`git branch --show-current`

Staged files:

!`git diff --cached --stat`

## Steps

1. If no files are listed above, reply "No staged changes." and stop.
2. Read the staged changes with `git diff --cached`. If the diff is very large, read the most
   important files one at a time with `git diff --cached -- <path>`.
3. Reply with only the message, in a code block:

```
[branch_name] Short git message goes here
```

## Rules

- Describe staged changes only. Ignore unstaged and untracked files.
- Use the exact branch name. If it is empty (detached HEAD), use `HEAD`.
- One line, ideally 72 characters or fewer including the branch. Start with an imperative verb
  ("Add", "Fix", "Update") and a capital letter, with no full stop at the end.
- If the changes are unrelated, summarize the main one or what they share.
- No body, no `feat:`-style prefix, no co-author or attribution lines.
- Never run `git add`, `git commit` or anything else that changes the repo.
