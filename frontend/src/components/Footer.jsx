import React from 'react';
import { Link } from 'react-router-dom';
import { Mail, Phone, MapPin } from 'lucide-react';
import { footerData } from '../mockData';

const Footer = () => {
  return (
    <footer className="bg-gray-900 text-white">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
          {/* About Column */}
          <div className="lg:col-span-2">
            <div className="flex items-center space-x-3 mb-6">
              <div className="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-lg flex items-center justify-center">
                <span className="text-white font-bold text-xl">STG</span>
              </div>
              <span className="text-2xl font-bold">Scan Tech Group</span>
            </div>
            <p className="text-gray-400 mb-6 leading-relaxed max-w-md">
              {footerData.about}
            </p>
            <div className="flex items-center space-x-2 text-emerald-400">
              <div className="flex items-center space-x-4">
                <div className="px-4 py-2 bg-gray-800 rounded">
                  <span className="font-bold">40+</span>
                  <span className="text-xs text-gray-400 ml-1">Years</span>
                </div>
                <div className="px-4 py-2 bg-gray-800 rounded">
                  <span className="font-bold">8</span>
                  <span className="text-xs text-gray-400 ml-1">Countries</span>
                </div>
                <div className="px-4 py-2 bg-gray-800 rounded">
                  <span className="font-bold">20+</span>
                  <span className="text-xs text-gray-400 ml-1">Companies</span>
                </div>
              </div>
            </div>
          </div>
          
          {/* Quick Links */}
          <div>
            <h4 className="font-bold text-lg mb-6 text-emerald-400">Quick Links</h4>
            <ul className="space-y-3">
              {footerData.quickLinks.map((link) => (
                <li key={link.id}>
                  <Link
                    to={link.path}
                    className="text-gray-400 hover:text-emerald-400 transition-colors"
                  >
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>
          
          {/* Services */}
          <div>
            <h4 className="font-bold text-lg mb-6 text-emerald-400">Our Services</h4>
            <ul className="space-y-3">
              {footerData.services.map((service) => (
                <li key={service.id}>
                  <Link
                    to={service.path}
                    className="text-gray-400 hover:text-emerald-400 transition-colors text-sm"
                  >
                    {service.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </div>
        
        {/* Contact Info */}
        <div className="mt-12 pt-8 border-t border-gray-800">
          <div className="grid md:grid-cols-3 gap-6 mb-8">
            <div className="flex items-start space-x-3">
              <div className="w-10 h-10 bg-emerald-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <MapPin className="h-5 w-5 text-emerald-400" />
              </div>
              <div>
                <h5 className="font-semibold mb-1">Location</h5>
                <p className="text-gray-400 text-sm">{footerData.contact.address}</p>
              </div>
            </div>
            
            <div className="flex items-start space-x-3">
              <div className="w-10 h-10 bg-emerald-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <Phone className="h-5 w-5 text-emerald-400" />
              </div>
              <div>
                <h5 className="font-semibold mb-1">Phone</h5>
                <p className="text-gray-400 text-sm">{footerData.contact.phone}</p>
              </div>
            </div>
            
            <div className="flex items-start space-x-3">
              <div className="w-10 h-10 bg-emerald-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <Mail className="h-5 w-5 text-emerald-400" />
              </div>
              <div>
                <h5 className="font-semibold mb-1">Email</h5>
                <p className="text-gray-400 text-sm">{footerData.contact.email}</p>
              </div>
            </div>
          </div>
        </div>
        
        {/* Copyright */}
        <div className="text-center pt-8 border-t border-gray-800">
          <p className="text-gray-500 text-sm">
            &copy; {new Date().getFullYear()} Scan Tech Group. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
