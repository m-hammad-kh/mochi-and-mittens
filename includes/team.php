<?php
// Replace these role slots with actual names and team-approved photos after assignment.
$roles = [
    ['Project Lead & DevOps', 'mochi'],
    ['UI/UX Designer', 'taro'],
    ['Front-end Developer', 'mittens'],
    ['JavaScript Developer', 'cinnamon'],
    ['Back-end Developer', 'nori'],
    ['Database Administrator', 'pebble'],
    ['Content & QA Lead', 'cloud'],
];

return array_map(static fn($role, $i) => [
    'name' => 'Member ' . ($i + 1),
    'role' => $role[0],
    'image' => 'assets/images/' . $role[1] . '.webp',
    'alt' => 'Temporary cat plush avatar',
], $roles, array_keys($roles));
