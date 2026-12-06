# Pathway map (format_pathway)

A Moodle course format that turns a course into a Duolingo-style learning trail.
Units become banners, completion-tracked activities become nodes on a winding path, and learners get
XP, levels, streaks, badges, an opt-in leaderboard, spaced-repetition weak spots and a study plan.

## Features

- **Winding trail.** Every completion-tracked activity is a node: completed, up next, available, locked or needs review.
  The up-next node pulses (unless the user prefers reduced motion).
- **XP, levels and streaks.** XP is awarded once per activity on completion (10 to 25 depending on the grade).
  A streak stays alive until the end of the day after the last active day.
- **Daily goal ring.** Today's XP against the learner's goal.
- **Badges.** Eight achievements, awarded automatically and highlighted as "New!" for a day:

  | Badge | Earned when |
  | --- | --- |
  | First step | You complete your first activity |
  | On a roll | You reach a 3 day streak |
  | Week warrior | You reach a 7 day streak |
  | High flyer | You reach level 5 |
  | Unit cleared | You finish every activity in a unit |
  | Perfectionist | You score 100% on an activity |
  | Sharp memory | A weak spot graduates through reviews |
  | Course cleared | You finish every activity in the course |

- **Leaderboard (opt-in).** Ranks XP for the last 7 days and all time. Learners must join to see it and to appear on it,
  and can pick a nickname instead of their real name. Teachers can switch it off per course (Course format settings).
- **Weak spots.** Failed activities, and activities completed below the course threshold, enter a Leitner queue
  (1, 3, 7, 14, 30 days). "Got it" moves an item up a box and earns XP, "Still shaky" resets it, and after the last box
  it graduates.
- **Mark for review.** Every unlocked node has a button to add an activity to your weak spots by hand, or remove it.
  Manual marks are never cleared automatically.
- **Study plan.** Pick a target date and a daily goal. Remaining lessons and reviews are spread evenly over the days left,
  with a "today's mission" line.
- **Optional locking.** Turn on "Lock the path" so activities unlock in order. Weak spots never block progress.
- **Editing mode** shows the standard Moodle course editor, so teachers keep all their usual tools.
- Keyboard and screen reader friendly: every node announces its state.

### About badges

Moodle's core badges cannot be extended with new automatic criteria by a course format, so Pathway ships its own
achievement badges. They live in the plugin, are per course, and are exported and deleted by the privacy API.
If you also want official Moodle badges (with Open Badges backpack support), award them with
manual-issue criteria alongside these.

## Requirements

Moodle 5.0 or later (Bootstrap 5), PHP 8.2 or later. Activity completion must be enabled in the course and set on the activities.

## Install

1. Copy this folder to `course/format/pathway` (`public/course/format/pathway` on Moodle 5.1 and later).
2. Run the upgrade (Site administration > Notifications).
3. In a course, set Course format to "Pathway map".

Upgrading from 0.1.0 creates the badge and leaderboard tables automatically.

## The compiled JavaScript

`amd/build/pathway.min.js` is included and loads as is. It was produced with esbuild and wrapped in Moodle's AMD format,
not by Moodle's own Grunt pipeline, so it will not be byte-identical to what `grunt amd` generates and Moodle CI's
"grunt" step may report a difference. Regenerate it once from your Moodle root and commit the result:

```
npm install
npx grunt amd --root=course/format/pathway
```

The source map shipped here is a placeholder; Grunt replaces it with a real one.

## Tests and quality tooling

- **PHPUnit** (`tests/`): rules engine, manager and observer, web services, privacy provider.
- **Behat** (`tests/behat/pathway.feature`): empty trail, XP and badge after completing an activity, mark for review and
  practise, joining the leaderboard, teachers disabling the leaderboard.
- **CI**: `.github/workflows/ci.yml` runs [moodle-plugin-ci](https://moodlehq.github.io/moodle-plugin-ci/) on Moodle 5.0 and
  5.1: phplint, phpmd, phpcs (moodle standard), phpdoc, validate, savepoints, mustache, grunt, PHPUnit and Behat.

These tests were written without access to a running Moodle, so run them once and expect to adjust a selector or a
line of code here and there, especially in the Behat steps.

## Privacy

Stored per learner and course: XP ledger, weak spot queue, study plan, badges and leaderboard membership (with optional nickname).
All of it is declared in the privacy provider and covered by export and deletion. Leaderboard members only ever see
other members' nickname (or name) and XP.

## Ideas for next steps

A class-wide teacher dashboard of weak spots, team challenges, Moodle App support, and mapping achievements
to Moodle badges with a small custom bridge.

## Author and copyright

Copyright 2026 [Nexterday](https://github.com/Nexterday).

## License

GNU GPL v3 or later (http://www.gnu.org/copyleft/gpl.html).
