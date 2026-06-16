-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Июн 16 2026 г., 19:05
-- Версия сервера: 5.7.27-30-log
-- Версия PHP: 8.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `safarovsom`
--

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `hall` varchar(100) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `payment` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Новая'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `user_id`, `hall`, `date`, `payment`, `status`) VALUES
(2, 5, 'Зал', '2026-06-19', 'Наличные', 'Новая'),
(4, 6, 'Ресторан', '2026-06-18', 'Карта', 'Новая');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `request_id` int(11) DEFAULT NULL,
  `review_text` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fio` varchar(255) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `fio`, `tel`, `email`, `role`) VALUES
(1, '11', '$2y$10$NSe5Z0PScWSprH556UENBOT9Woe4DA6MTC.NibD1JQJ.S7HOZfuNu', 'dsdsd', '121212', 'sqs@sdsd', 'user'),
(2, '22', '$2y$10$y/FWvqB0qXOH2bhtOIrQ.urZy8M1nCeeJogbQuB5U/2fDxJZrnJwu', 'dsdsd', '121212', 'sqs@sdsd', 'admin'),
(3, '34', '$2y$10$LwAwDweBytEOlT27NSVIqu1HO7RFRpuht8id0zkzc25j9eTJNq9Vu', 'dsdsd', '121212', 'sqs@sdsd', 'user'),
(4, '55', '$2y$10$Kl80yNRx3p6DICBFxx6S1Ost3humL4OJ7QbtHM4yCfXwXKHH8Op5G', 'dsdsd', '121212', 'sqs@sdsd', 'user'),
(5, '101', '$2y$10$mq8ExmFL8NG9FVzy.xu7MeWgrw5ceT0Lb1mDUAg3pw8ka5vZB5vdW', 'dsdsd', '121212', 'sqs@sdsd', 'user'),
(6, '21', '$2y$10$BsFCAMJc2rqMBSi8IqmlvOXxemI7PT2tiIbzW3BLNgdA1QR87Ut2y', '22', '232323', '22@2121', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
