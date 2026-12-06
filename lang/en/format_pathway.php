<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for the Pathway course format.
 *
 * @package    format_pathway
 * @author     Nexterday (https://github.com/Nexterday)
 * @copyright  2026 Nexterday
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allcomplete'] = 'You finished every lesson. Keep your weak spots fresh with a review.';
$string['badge_courseclear'] = 'Course cleared';
$string['badge_firststep'] = 'First step';
$string['badge_levelfive'] = 'High flyer';
$string['badge_onaroll'] = 'On a roll';
$string['badge_perfectionist'] = 'Perfectionist';
$string['badge_sharpmemory'] = 'Sharp memory';
$string['badge_unitclear'] = 'Unit cleared';
$string['badge_weekwarrior'] = 'Week warrior';
$string['badgehint_courseclear'] = 'Finish every activity in the course.';
$string['badgehint_firststep'] = 'Complete your first activity.';
$string['badgehint_levelfive'] = 'Reach level 5.';
$string['badgehint_onaroll'] = 'Reach a 3 day streak.';
$string['badgehint_perfectionist'] = 'Score 100% on an activity.';
$string['badgehint_sharpmemory'] = 'Master a weak spot through reviews.';
$string['badgehint_unitclear'] = 'Finish every activity in a unit.';
$string['badgehint_weekwarrior'] = 'Reach a 7 day streak.';
$string['badges'] = 'Badges';
$string['badgesearned'] = '{$a->earned} of {$a->total} earned';
$string['boardalltime'] = 'All time';
$string['boarddisabled'] = 'The leaderboard is turned off for this course.';
$string['boardintro'] = 'Join to compare XP with classmates who join too. Others only see your nickname (or name) and XP.';
$string['boardjoin'] = 'Join leaderboard';
$string['boardleave'] = 'Leave leaderboard';
$string['boardsaved'] = 'Leaderboard updated';
$string['boardupdate'] = 'Save nickname';
$string['boardweekly'] = 'Last 7 days';
$string['cannotflag'] = 'This activity cannot be added to your weak spots.';
$string['continuebutton'] = 'Continue learning';
$string['dailygoal'] = 'Daily goal';
$string['defaultgoal'] = 'Default daily XP goal';
$string['defaultgoal_help'] = 'The daily goal for learners who have not set a study plan.';
$string['earnedon'] = 'Earned {$a}';
$string['flagadded'] = 'Added to your weak spots';
$string['flagremoved'] = 'Removed from your weak spots';
$string['goalprogress'] = '{$a->xp} of {$a->goal} XP today';
$string['goalreached'] = 'Goal reached. Great work!';
$string['gotit'] = 'Got it';
$string['leaderboard'] = 'Leaderboard';
$string['leaderboard_help'] = 'Lets learners opt in to a leaderboard that ranks XP earned this week and all time. Only learners who join can see it, and only joined learners appear.';
$string['level'] = 'Level {$a}';
$string['lockpath'] = 'Lock the path';
$string['lockpath_help'] = 'When enabled, an activity unlocks once the previous one is completed. Weak spots do not block progress.';
$string['markreview'] = 'Mark for review';
$string['newbadge'] = 'New!';
$string['newsectionname'] = 'New name for unit {$a}';
$string['nextreview'] = 'Next review: {$a}';
$string['nickname'] = 'Nickname (optional)';
$string['nocompletion'] = 'No activities with completion tracking were found. Turn on activity completion so the pathway can show progress.';
$string['noreviewitem'] = 'This activity is not in your weak spots.';
$string['planclear'] = 'Remove plan';
$string['planempty'] = 'Pick a target date and your remaining lessons and reviews are spread evenly over the days left.';
$string['plangoal'] = 'Daily XP goal';
$string['planmission'] = 'Today: {$a->lessons} lessons and {$a->reviews} reviews.';
$string['planmoredays'] = '+ {$a} more days';
$string['planoverdue'] = 'Your target date has passed. Pick a new one to refresh your plan.';
$string['plansave'] = 'Save plan';
$string['plansaved'] = 'Plan updated';
$string['plansummary'] = 'Target: {$a->date}. {$a->days} days to go, today included.';
$string['plantarget'] = 'Target date';
$string['plantasks'] = '{$a->lessons} lessons, {$a->reviews} reviews';
$string['pluginname'] = 'Pathway map';
$string['privacy:metadata:badge'] = 'Badges a learner earned in a course.';
$string['privacy:metadata:badge:badgekey'] = 'Which badge was earned.';
$string['privacy:metadata:badge:courseid'] = 'The course.';
$string['privacy:metadata:badge:timecreated'] = 'When the badge was earned.';
$string['privacy:metadata:badge:userid'] = 'The learner.';
$string['privacy:metadata:board'] = 'A learner\'s opt-in leaderboard membership.';
$string['privacy:metadata:board:courseid'] = 'The course.';
$string['privacy:metadata:board:nickname'] = 'The nickname shown to other leaderboard members.';
$string['privacy:metadata:board:timecreated'] = 'When the learner joined.';
$string['privacy:metadata:board:userid'] = 'The learner.';
$string['privacy:metadata:plan'] = 'A learner\'s study plan for a course.';
$string['privacy:metadata:plan:courseid'] = 'The course.';
$string['privacy:metadata:plan:dailygoal'] = 'The learner\'s daily XP goal.';
$string['privacy:metadata:plan:targetdate'] = 'The learner\'s target date.';
$string['privacy:metadata:plan:timemodified'] = 'When the plan last changed.';
$string['privacy:metadata:plan:userid'] = 'The learner.';
$string['privacy:metadata:review'] = 'A learner\'s weak spot queue and review schedule.';
$string['privacy:metadata:review:box'] = 'How well the learner knows the activity.';
$string['privacy:metadata:review:cmid'] = 'The activity to review.';
$string['privacy:metadata:review:courseid'] = 'The course.';
$string['privacy:metadata:review:nextreview'] = 'When the next review is due.';
$string['privacy:metadata:review:reason'] = 'Why the activity became a weak spot.';
$string['privacy:metadata:review:timemodified'] = 'When the entry last changed.';
$string['privacy:metadata:review:userid'] = 'The learner.';
$string['privacy:metadata:xp'] = 'XP earned by a learner in a course.';
$string['privacy:metadata:xp:cmid'] = 'The activity that earned the XP.';
$string['privacy:metadata:xp:courseid'] = 'The course the XP was earned in.';
$string['privacy:metadata:xp:reason'] = 'Whether the XP came from a completion or a review.';
$string['privacy:metadata:xp:timecreated'] = 'When the XP was earned.';
$string['privacy:metadata:xp:userid'] = 'The learner.';
$string['privacy:metadata:xp:xp'] = 'The amount of XP.';
$string['reviewmastered'] = 'Mastered! It has left your weak spots. +{$a} XP';
$string['reviewsaved'] = 'Review saved. +{$a} XP';
$string['reviewthreshold'] = 'Weak spot threshold';
$string['reviewthreshold_help'] = 'Activities completed with a grade below this percentage, or failed, join the learner\'s weak spots.';
$string['revisit'] = 'Revisit';
$string['section0name'] = 'Start here';
$string['sectionname'] = 'Unit';
$string['state_current'] = 'Up next';
$string['state_done'] = 'Completed';
$string['state_locked'] = 'Locked';
$string['state_todo'] = 'Available';
$string['state_weak'] = 'Needs review';
$string['stillshaky'] = 'Still shaky';
$string['streakbest'] = 'Best: {$a}';
$string['streakdays'] = '{$a} day streak';
$string['strength'] = 'Strength {$a} of 5';
$string['studyplan'] = 'Study plan';
$string['unitname'] = 'Unit {$a}';
$string['unitprogress'] = '{$a->done} of {$a->total} complete';
$string['unmarkreview'] = 'Remove from weak spots';
$string['weakspots'] = 'Weak spots';
$string['weakspotsintro'] = 'Revisit these to lock them in. Each time you remember one, it comes back later and later.';
$string['xptonext'] = '{$a} XP to the next level';
$string['xpvalue'] = '{$a} XP';
$string['yourprogress'] = 'Your progress';
