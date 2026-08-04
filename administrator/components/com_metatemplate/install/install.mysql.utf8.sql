CREATE TABLE IF NOT EXISTS `#__metatemplaterule` (
  `id` int(11) NOT NULL auto_increment,
  `published` tinyint(1) NOT NULL default '0',
  `title` varchar(255) NOT NULL,
  `comments` text NOT NULL,

  `rule` text NOT NULL,
  `params` text NOT NULL default '',
  `ordering` int(11) NOT NULL default '0',

  PRIMARY KEY  (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=utf8;

INSERT IGNORE INTO `#__metatemplaterule` ( `id`, `published`, `title`, `comments`, `rule`, `params`, `ordering` ) 
  VALUES
(1, 0, 'Example: Set cookied template', 'If you enable this rule, any template set with a template controller such as Template Chooser, JoomlaGear Template Changer etc will be set as the default template before any rules are run. If no other rules override this template, it will remain set.', '', 'honour_gpc=1\nsucceed_action1=0\nfail_action1=0\nsucceed_rule=1\nfail_rule=1', 0)

;