SET FOREIGN_KEY_CHECKS=0;
INSERT INTO `roles` (`id`, `name`, `nice_name`, `role_type`, `tenant_id`, `guard_name`, `status`, `is_default`, `is_automatic`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`) VALUES
(1, 'Super Admin', 'Super Admin', 'super', NULL, 'web', 1, 0, 1, '2024-09-22 08:37:58', '2024-09-22 08:37:58', NULL, NULL, NULL),
(2, '4638417226647629017251622e711f589d615d560b820a03865334a', 'Star', 'master', 1, 'web', 1, 0, 1, '2024-09-22 08:37:58', '2024-10-02 07:57:11', NULL, 1, 1),
(3, '7926172699427975f8d0ab1ae703c7acaa6202328396a9a4ccf440', 'Role 1', 'user', 1, 'web', 1, 1, 0, '2024-09-22 08:37:59', '2024-10-11 10:07:32', NULL, 2, 2),
(4, '745331725727768982854fa1d305c9b1e3314aa843a47c6f71f6608', 'Demo', 'master', 2, 'web', 1, 0, 1, '2024-09-22 08:37:59', '2024-10-02 07:57:14', NULL, 1, 1),
(5, '9861726171531cf002ecc3433f0fa78da82cb66910f4cc273f323', 'Test', 'master', 3, 'web', 1, 0, 1, '2024-09-22 08:37:59', '2024-10-02 07:57:17', NULL, 1, 1),
(6, '5326217263303226ccbeec1d22f3db1e82082c01b8d951dc5c27383', 'Master', 'master', 4, 'web', 1, 0, 1, '2024-09-22 08:38:00', '2024-10-02 07:57:21', NULL, 1, 1),
(9, '373731727177633346879b8accb5b8878b6ac15635114d3d2548cfe', 'APIT', 'master', 6, 'web', 1, 0, 1, '2024-09-24 11:33:53', '2024-10-02 07:57:34', NULL, 1, 1),
(10, '834417272587398af2212fa6bb0da471e2fa18568845917848a59f', 'shhubhu', 'master', 7, 'web', 1, 0, 1, '2024-09-25 10:05:39', '2024-10-02 07:57:37', NULL, 1, 1),
(11, '8520417272591711b854e8cff3ac2ed69eca7e33c006a5562686e3e', 'srini', 'master', 8, 'web', 1, 0, 1, '2024-09-25 10:12:51', '2024-10-02 07:57:39', NULL, 1, 1),
(14, '2847317275258100d97ed136e00e841a579a4c5dbc7f02752165c4f', 'superadmin', 'user', 8, 'web', 1, 1, 0, '2024-09-28 12:16:50', '2024-09-28 12:16:50', NULL, 19, NULL),
(15, '965781727525885e471f5e2b2b4ea0b1bd6048bfc8aaaa889b891fb', 'full acess', 'user', 8, 'web', 1, 0, 0, '2024-09-28 12:18:05', '2024-09-28 12:18:05', NULL, 19, NULL),
(18, '31248172794576250af3c9c138317c7b6603f08814e7f94b2fb2259', 'Test', 'user', 8, 'web', 1, 0, 0, '2024-10-03 08:56:02', '2024-10-03 08:56:02', NULL, 32, NULL),
(19, '4640517282793830558e879cc3a125824e90a704887f22ddd5dd6e0', 'Team leader', 'user', 8, 'web', 1, 0, 0, '2024-10-07 05:36:23', '2024-10-07 05:36:23', NULL, 29, NULL),
(22, '868781728906410904a0e4f2fcb47fda9a8c03ce1024d634acf7083', 'mayank', 'master', 10, 'web', 1, 0, 1, '2024-10-14 11:46:50', '2024-10-14 11:46:50', NULL, 1, NULL),
(23, '523961728906580652e582af87987fd3d66ef464a7740a26200190d', 'testing', 'user', 10, 'web', 1, 0, 0, '2024-10-14 11:49:40', '2024-10-14 11:49:40', NULL, 43, NULL),
(24, 'Srini super admin', 'Srini super admin', 'super', NULL, 'web', 1, 0, 1, '2024-09-22 08:37:58', '2024-09-22 08:37:58', NULL, NULL, NULL),
(25, 'Ricky super admin', 'Ricky super admin', 'super', NULL, 'web', 1, 0, 1, '2024-09-22 08:37:58', '2024-09-22 08:37:58', NULL, NULL, NULL);

SET FOREIGN_KEY_CHECKS=1;