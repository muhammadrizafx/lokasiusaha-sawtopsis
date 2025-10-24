/*
 Navicat Premium Data Transfer

 Source Server         : mysql
 Source Server Type    : MySQL
 Source Server Version : 50624
 Source Host           : localhost:3306
 Source Schema         : db_lokasiusaha

 Target Server Type    : MySQL
 Target Server Version : 50624
 File Encoding         : 65001

 Date: 22/08/2022 22:33:46
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif`  (
  `no_id` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k1` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k2` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k3` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k4` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k5` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k6` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('1', 'Lokasi 1', '5', '4', '3', '1', '1', '3');
INSERT INTO `tbl_alternatif` VALUES ('2', 'Lokasi 2', '4', '5', '4', '1', '2', '3');
INSERT INTO `tbl_alternatif` VALUES ('3', 'Lokasi 3', '2', '3', '3', '1', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('4', 'Lokasi 4', '2', '5', '4', '1', '1', '2');
INSERT INTO `tbl_alternatif` VALUES ('5', 'Lokasi 5', '5', '4    ', '2', '1', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('6', 'Lokasi 6', '1', '3    ', '4', '2', '2', '3');
INSERT INTO `tbl_alternatif` VALUES ('7', 'Lokasi 7', '3', '5    ', '3', '1', '1', '3');
INSERT INTO `tbl_alternatif` VALUES ('8', 'Lokasi 8', '1', '5    ', '3', '1', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('9', 'Lokasi 9', '5', '1    ', '1', '1', '2', '3');
INSERT INTO `tbl_alternatif` VALUES ('10', 'Lokasi 10', '5', '2', '4', '2', '2', '1');

-- ----------------------------
-- Table structure for tbl_prediksi
-- ----------------------------
DROP TABLE IF EXISTS `tbl_prediksi`;
CREATE TABLE `tbl_prediksi`  (
  `no_id` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nama_lokasi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai_rangking` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Table structure for tbl_rangking
-- ----------------------------
DROP TABLE IF EXISTS `tbl_rangking`;
CREATE TABLE `tbl_rangking`  (
  `no_id` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama_lokasi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai_rangking` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`no_id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_rangking
-- ----------------------------
INSERT INTO `tbl_rangking` VALUES ('P0001', 'Lokasi 1', '0.65333333333333');
INSERT INTO `tbl_rangking` VALUES ('P00010', 'Lokasi 10', '0.88');
INSERT INTO `tbl_rangking` VALUES ('P0002', 'Lokasi 2', '0.76133333333333');
INSERT INTO `tbl_rangking` VALUES ('P0003', 'Lokasi 3', '0.604');
INSERT INTO `tbl_rangking` VALUES ('P0004', 'Lokasi 4', '0.664');
INSERT INTO `tbl_rangking` VALUES ('P0005', 'Lokasi 5', '0.7');
INSERT INTO `tbl_rangking` VALUES ('P0006', 'Lokasi 6', '0.68533333333333');
INSERT INTO `tbl_rangking` VALUES ('P0007', 'Lokasi 7', '0.62933333333333');
INSERT INTO `tbl_rangking` VALUES ('P0008', 'Lokasi 8', '0.652');
INSERT INTO `tbl_rangking` VALUES ('P0009', 'Lokasi 9', '0.51333333333333');

-- ----------------------------
-- Table structure for tbl_ranktopsis
-- ----------------------------
DROP TABLE IF EXISTS `tbl_ranktopsis`;
CREATE TABLE `tbl_ranktopsis`  (
  `no_id` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`no_id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_ranktopsis
-- ----------------------------
INSERT INTO `tbl_ranktopsis` VALUES ('1', 'Lokasi 1', '0.6913');
INSERT INTO `tbl_ranktopsis` VALUES ('10', 'Lokasi 10', '0.5626');
INSERT INTO `tbl_ranktopsis` VALUES ('2', 'Lokasi 2', '0.7792');
INSERT INTO `tbl_ranktopsis` VALUES ('3', 'Lokasi 3', '0.4665');
INSERT INTO `tbl_ranktopsis` VALUES ('4', 'Lokasi 4', '0.5950');
INSERT INTO `tbl_ranktopsis` VALUES ('5', 'Lokasi 5', '0.6281');
INSERT INTO `tbl_ranktopsis` VALUES ('6', 'Lokasi 6', '0.5478');
INSERT INTO `tbl_ranktopsis` VALUES ('7', 'Lokasi 7', '0.6546');
INSERT INTO `tbl_ranktopsis` VALUES ('8', 'Lokasi 8', '0.5407');
INSERT INTO `tbl_ranktopsis` VALUES ('9', 'Lokasi 9', '0.4626');

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user`  (
  `username` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `password` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`username`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES ('admin', 'admin');
INSERT INTO `tbl_user` VALUES ('user', 'user');

SET FOREIGN_KEY_CHECKS = 1;
