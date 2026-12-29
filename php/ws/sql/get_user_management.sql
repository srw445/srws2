SELECT
    `連番`,
    `ID`,
    CASE
        WHEN `パスワード` IS NULL OR `パスワード` = '' THEN 0
        ELSE 1
    END AS `パスワード設定済み`,
    `設定値1`,
    `設定値2`,
    `設定値3`,
    `設定値4`,
    `設定値5`
FROM `ユーザ管理`
WHERE `削除F` = '0'
ORDER BY `ID`, `連番`
