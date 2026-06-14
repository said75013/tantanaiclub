import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-footer',
  imports: [CommonModule],
  templateUrl: './footer.component.html',
  styleUrl: './footer.component.css'
})
export class FooterComponent {
  year = new Date().getFullYear();

  links = [
    {
      title: 'Club', items: [
        { label: 'À propos', href: '#about' },
        { label: 'Membres', href: '#' },
        { label: 'Événements', href: '#events' },
        { label: 'Galerie', href: '#' },
      ]
    },
    {
      title: 'Formations', items: [
        { label: 'Python IA', href: '#formations' },
        { label: 'Machine Learning', href: '#formations' },
        { label: 'Deep Learning', href: '#formations' },
        { label: 'Prompt Engineering', href: '#formations' },
      ]
    },
    {
      title: 'Ressources', items: [
        { label: 'Blog', href: '#blog' },
        { label: 'Projets', href: '#projects' },
        { label: 'Bibliothèque', href: '#' },
        { label: 'Outils IA', href: '#' },
      ]
    },
  ];

  scrollTo(href: string) {
    if (href === '#') return;
    document.querySelector(href)?.scrollIntoView({ behavior: 'smooth' });
  }
}
