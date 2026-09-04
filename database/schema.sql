-- 路南短链数据库结构（仅表结构，不含业务数据）

CREATE TABLE IF NOT EXISTS `lunan_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `password` varchar(255) NOT NULL,
  `create_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `url_data` (
  `id` int(11) NOT NULL,
  `url` text NOT NULL,
  `code` varchar(32) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_code` (`code`(16))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
