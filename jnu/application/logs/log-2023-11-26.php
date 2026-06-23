<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2023-11-26 15:55:02 --> 404 Page Not Found: Assets/dist
ERROR - 2023-11-26 06:05:48 --> Query error: Operand should contain 1 column(s) - Invalid query: SELECT * FROM ci_issue WHERE DATE(`order_date`) IN (SELECT * FROM ci_issue) group by student_id
ERROR - 2023-11-26 06:24:27 --> Query error: Every derived table must have its own alias - Invalid query: SELECT * FROM  ( SELECT *  FROM ci_issue  ORDER BY order_date DESC  ) GROUP BY student_id
ERROR - 2023-11-26 06:24:57 --> Query error: Every derived table must have its own alias - Invalid query: SELECT * FROM  (SELECT *  FROM ci_issue  ORDER BY order_date DESC  ) GROUP BY student_id
ERROR - 2023-11-26 06:25:23 --> Query error: Every derived table must have its own alias - Invalid query: SELECT * FROM  (SELECT *  FROM ci_issue  ORDER BY order_date DESC) GROUP BY student_id
ERROR - 2023-11-26 06:32:19 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue  order by order_date desc group by student_id desc
ERROR - 2023-11-26 06:32:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue  order by order_date desc,group by student_id desc
ERROR - 2023-11-26 06:35:39 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue  order by order_date desc group by student_id desc
ERROR - 2023-11-26 06:43:43 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue order by order_date desc group by student_id desc
ERROR - 2023-11-26 06:47:03 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by ci_issue.student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue order by ci_issue.order_date desc group by ci_issue.student_id desc
ERROR - 2023-11-26 07:54:32 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by ci_issue.student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue order by ci_issue.order_date desc group by ci_issue.student_id desc
ERROR - 2023-11-26 07:54:46 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near 'group by ci_issue.student_id desc' at line 1 - Invalid query: SELECT * FROM ci_issue order by ci_issue.order_date desc group by ci_issue.student_id desc
ERROR - 2023-11-26 08:08:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '' at line 1 - Invalid query: SELECT * FROM(SELECT student_id FROM ci_issue GROUP BY student_id)AS x JOIN ci_issue USING (`group_id`,order_date
ERROR - 2023-11-26 08:08:56 --> Query error: Unknown column 'group_id' in 'from clause' - Invalid query: SELECT * FROM(SELECT student_id FROM ci_issue GROUP BY student_id)AS x JOIN ci_issue USING (`group_id`,order_date)
ERROR - 2023-11-26 08:09:15 --> Query error: Unknown column 'order_date' in 'from clause' - Invalid query: SELECT * FROM(SELECT student_id FROM ci_issue GROUP BY student_id)AS x JOIN ci_issue USING (`student_id`,order_date)
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Undefined index: keyword /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 60
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:12:13 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:12:14 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Undefined index: keyword /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 60
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:12:27 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:12:28 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:12:50 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:12:51 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:12:56 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:12:57 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:13:05 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:13:05 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 18:13:06 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Undefined index: keyword /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 60
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:14:55 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:14:56 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:15:04 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:15:05 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:15:08 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:15:08 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:15:19 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:15:20 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:15:23 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:15:23 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 18:15:24 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Undefined index: keyword /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 60
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:16:15 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:16:15 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:16:20 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:16:20 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Undefined index: keyword /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 60
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:18:36 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:18:36 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:18:40 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:18:41 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:18:44 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:18:45 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'st_id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 158
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'sid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 163
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'cid' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 164
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'stream_name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 169
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'name' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 174
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'firstname' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 185
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'roll_no' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 187
ERROR - 2023-11-26 08:18:49 --> Severity: Notice --> Trying to get property 'id' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 191
ERROR - 2023-11-26 18:18:50 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
ERROR - 2023-11-26 08:18:53 --> Severity: Notice --> Trying to get property 'book_remain' of non-object /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 64
ERROR - 2023-11-26 08:18:54 --> Severity: Notice --> Undefined variable: user /home/vtdemo/public_html/library/adminlite/application/views/admin/borrow/borrow1.php 145
ERROR - 2023-11-26 18:18:54 --> 404 Page Not Found: Assets/jquery.dataTables.min.js
