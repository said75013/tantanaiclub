import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-about',
  imports: [CommonModule],
  templateUrl: './about.component.html',
  styleUrl: './about.component.css'
})
export class AboutComponent {
  values = [
    {
      icon: '🎯', title: 'Sensibilisation à l\'IA',
      desc: 'Rendre l\'intelligence artificielle accessible à tous les jeunes du sud du Maroc.',
      bg: 'rgba(249,115,22,0.15)'
    },
    {
      icon: '📡', title: 'Formation & Compétences',
      desc: 'Programmes de formation pratiques en Python, ML, Deep Learning et IA générative.',
      bg: 'rgba(212,169,106,0.15)'
    },
    {
      icon: '🤝', title: 'Projets collaboratifs',
      desc: 'Développement de solutions IA adaptées aux défis locaux : agriculture, santé, commerce.',
      bg: 'rgba(249,115,22,0.15)'
    },
    {
      icon: '🌐', title: 'Préservation culturelle',
      desc: 'Utiliser l\'IA pour valoriser le tachelhit et la culture amazighe à travers la technologie.',
      bg: 'rgba(212,169,106,0.15)'
    },
    {
      icon: '🏆', title: 'Opportunités & Carrière',
      desc: 'Connecter les membres avec des stages, emplois et compétitions à l\'échelle nationale.',
      bg: 'rgba(249,115,22,0.15)'
    },
  ];
}