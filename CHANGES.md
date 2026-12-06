# Changelog

## 0.2.1

- Bootstrap 5 only: replaced deprecated Bootstrap 4 classes (form-group, custom-select, badge-*, sr-only, text-muted).
- Requires Moodle 5.0 or later.
- Fixed the course page crash caused by a non-existent format API call.

## 0.2.0

- Achievement badges (8 of them), awarded automatically and highlighted when new.
- Opt-in leaderboard (last 7 days and all time) with optional nicknames; teachers can switch it off per course.
- "Mark for review" button on every unlocked node, to add or remove a weak spot by hand.
- Compiled AMD module in `amd/build`.
- Behat feature file and more PHPUnit coverage; privacy provider covers the new tables.
- Upgrade step creating the badge and leaderboard tables.

## 0.1.0

- First release: trail view, XP, levels, streaks, daily goal, spaced-repetition weak spots, study plan, privacy API.
