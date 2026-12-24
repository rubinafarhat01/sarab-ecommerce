-- Run this once in phpMyAdmin (database web1_db > SQL tab) to add the colour settings
USE `web1_db`;
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_primary','#8d0240');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_primary_dark','#5e012b');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_secondary','#1045a8');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_secondary_text','#4a7fd8');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_dark','#1b2021');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_green','#17223b');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_green_dark','#0e1628');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_cream','#f4f6fb');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_cream2','#e6ebf5');
INSERT IGNORE INTO `settings` (`setting_key`,`setting_value`) VALUES ('color_light','#f2f4f8');
