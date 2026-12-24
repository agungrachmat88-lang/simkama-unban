-- RB03-15 username uniqueness preflight
-- READ-ONLY. Run against a reviewed backup/disposable copy BEFORE the migration.
-- Both result sets MUST be empty. Do not auto-rename or merge user accounts.

-- 1) Existing values must already be canonical lowercase ASCII usernames.
SELECT id, username
FROM iam_pengguna
WHERE username <> LOWER(TRIM(username))
   OR username REGEXP '[^a-z0-9._-]'
   OR CHAR_LENGTH(username) < 3
   OR CHAR_LENGTH(username) > 100
ORDER BY id;

-- 2) No duplicates after the exact application normalization rule.
SELECT LOWER(TRIM(username)) AS canonical_username,
       COUNT(*) AS duplicate_count,
       GROUP_CONCAT(id ORDER BY id) AS affected_user_ids
FROM iam_pengguna
GROUP BY LOWER(TRIM(username))
HAVING COUNT(*) > 1
ORDER BY canonical_username;

-- If either query returns rows: STOP. Resolve each account with the authorized
-- institutional account owner and retain an auditable decision. Never guess identity.
