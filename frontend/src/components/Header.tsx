import { Navbar, Container, Nav } from 'react-bootstrap';
import logo from '../assets/logo.png';
import styles from './Header.module.scss';
import { NavLink } from 'react-router';

function Header() {
  return (
    <Navbar className={styles.app_header}>
      <Container fluid>
        <div className={styles.header_actions}>
          <Navbar.Brand href="/">
            <img src={logo} alt="Atelier des Auteurs" className={styles.header_logo} />
          </Navbar.Brand>

          <Nav.Link as={NavLink} to="/profile" className={styles.profile_link}>
            <i className="bi bi-person-circle" />
          </Nav.Link>
        </div>

        <Navbar.Text className={styles.header_title}>Tableau de bord</Navbar.Text>

        <button
          type="button"
          aria-label="Déconnexion"
          className={`btn btn-icon theme-secondary ${styles.header_logout_button}`}
        >
          <i className="bi bi-box-arrow-right" />
        </button>
      </Container>
    </Navbar>
  );
}

export default Header;
