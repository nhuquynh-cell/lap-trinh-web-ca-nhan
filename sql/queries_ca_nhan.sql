-- Cau 1: Lich su lam bai kem ten nguoi dung
SELECT qa.id AS ma_luot,
       COALESCE(u.full_name, 'Khach') AS nguoi_lam,
       qa.topic AS chu_de,
       qa.score_pct AS ty_le_dung,
       qa.correct_q AS so_cau_dung,
       qa.wrong_q AS so_cau_sai,
       qa.total_q AS tong_cau,
       qa.created_at AS thoi_gian
FROM quiz_attempts qa
LEFT JOIN users u ON u.id = qa.user_id
ORDER BY qa.created_at DESC, qa.id DESC;

-- Cau 2: Chi tiet cau tra loi theo tung luot
SELECT aa.attempt_id AS ma_luot,
       q.id AS ma_cau_hoi,
       q.question_text AS noi_dung_cau_hoi,
       aa.picked_ans AS dap_an_chon,
       q.correct_ans AS dap_an_dung,
       aa.is_correct AS dung_hay_sai,
       q.note AS giai_thich
FROM attempt_answers aa
INNER JOIN questions q ON q.id = aa.question_id
WHERE aa.attempt_id = 8
ORDER BY q.id ASC;

-- Cau 3: Thong ke diem theo chu de
SELECT topic AS chu_de,
       COUNT(*) AS so_luot_lam,
       ROUND(AVG(score_pct), 2) AS diem_trung_binh_pct,
       MAX(score_pct) AS diem_cao_nhat_pct
FROM quiz_attempts
GROUP BY topic
ORDER BY diem_trung_binh_pct DESC;
