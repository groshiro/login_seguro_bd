--
-- PostgreSQL database dump
--

\restrict Gsj1aM2Vr8d0PowYLMgI9NMx86wwhMpCncLspRf7PAH8edSOuuvJybQKBci7vhA

-- Dumped from database version 18.1
-- Dumped by pg_dump version 18.1

-- Started on 2025-11-29 21:37:22

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 6 (class 2615 OID 29352)
-- Name: clientes; Type: SCHEMA; Schema: -; Owner: usuario
--

CREATE SCHEMA clientes;


ALTER SCHEMA clientes OWNER TO usuario;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 221 (class 1259 OID 29354)
-- Name: dados_basicos; Type: TABLE; Schema: clientes; Owner: usuario
--

CREATE TABLE clientes.dados_basicos (
    id integer NOT NULL,
    nome character varying(50) NOT NULL,
    sobrenome character varying(50)
);


ALTER TABLE clientes.dados_basicos OWNER TO usuario;

--
-- TOC entry 220 (class 1259 OID 29353)
-- Name: dados_basicos_id_seq; Type: SEQUENCE; Schema: clientes; Owner: usuario
--

CREATE SEQUENCE clientes.dados_basicos_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE clientes.dados_basicos_id_seq OWNER TO usuario;

--
-- TOC entry 5023 (class 0 OID 0)
-- Dependencies: 220
-- Name: dados_basicos_id_seq; Type: SEQUENCE OWNED BY; Schema: clientes; Owner: usuario
--

ALTER SEQUENCE clientes.dados_basicos_id_seq OWNED BY clientes.dados_basicos.id;


--
-- TOC entry 223 (class 1259 OID 29363)
-- Name: usuario; Type: TABLE; Schema: public; Owner: usuario
--

CREATE TABLE public.usuario (
    id integer CONSTRAINT usuarios_id_not_null NOT NULL,
    login character varying(50) CONSTRAINT usuarios_login_not_null NOT NULL,
    senha_hash character varying(255) CONSTRAINT usuarios_senha_hash_not_null NOT NULL,
    email character varying(255),
    data_cadastro timestamp with time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.usuario OWNER TO usuario;

--
-- TOC entry 222 (class 1259 OID 29362)
-- Name: usuarios_id_seq; Type: SEQUENCE; Schema: public; Owner: usuario
--

CREATE SEQUENCE public.usuarios_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.usuarios_id_seq OWNER TO usuario;

--
-- TOC entry 5024 (class 0 OID 0)
-- Dependencies: 222
-- Name: usuarios_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: usuario
--

ALTER SEQUENCE public.usuarios_id_seq OWNED BY public.usuario.id;


--
-- TOC entry 4862 (class 2604 OID 29357)
-- Name: dados_basicos id; Type: DEFAULT; Schema: clientes; Owner: usuario
--

ALTER TABLE ONLY clientes.dados_basicos ALTER COLUMN id SET DEFAULT nextval('clientes.dados_basicos_id_seq'::regclass);


--
-- TOC entry 4863 (class 2604 OID 29366)
-- Name: usuario id; Type: DEFAULT; Schema: public; Owner: usuario
--

ALTER TABLE ONLY public.usuario ALTER COLUMN id SET DEFAULT nextval('public.usuarios_id_seq'::regclass);


--
-- TOC entry 4866 (class 2606 OID 29361)
-- Name: dados_basicos dados_basicos_pkey; Type: CONSTRAINT; Schema: clientes; Owner: usuario
--

ALTER TABLE ONLY clientes.dados_basicos
    ADD CONSTRAINT dados_basicos_pkey PRIMARY KEY (id);


--
-- TOC entry 4868 (class 2606 OID 29373)
-- Name: usuario usuarios_login_key; Type: CONSTRAINT; Schema: public; Owner: usuario
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT usuarios_login_key UNIQUE (login);


--
-- TOC entry 4870 (class 2606 OID 29371)
-- Name: usuario usuarios_pkey; Type: CONSTRAINT; Schema: public; Owner: usuario
--

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT usuarios_pkey PRIMARY KEY (id);


-- Completed on 2025-11-29 21:37:23

--
-- PostgreSQL database dump complete
--

\unrestrict Gsj1aM2Vr8d0PowYLMgI9NMx86wwhMpCncLspRf7PAH8edSOuuvJybQKBci7vhA

