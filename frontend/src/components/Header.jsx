import React, { useState, useRef, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Button } from '../components/ui/button';
import { Menu, X, ChevronDown } from 'lucide-react';
import { headerData } from '../mockData';

const Header = () => {
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isServicesOpen, setIsServicesOpen] = useState(false);
  const dropdownRef = useRef(null);
  const timeoutRef = useRef(null);
  const location = useLocation();

  const isActive = (path) => location.pathname === path;

  const handleMouseEnter = () => {
    if (timeoutRef.current) {
      clearTimeout(timeoutRef.current);
    }
    setIsServicesOpen(true);
  };

  const handleMouseLeave = () => {
    timeoutRef.current = setTimeout(() => {
      setIsServicesOpen(false);
    }, 200);
  };

  useEffect(() => {
    return () => {
      if (timeoutRef.current) {
        clearTimeout(timeoutRef.current);
      }
    };
  }, []);

  return (
    <header className="fixed top-0 left-0 right-0 z-50 bg-gray-900/95 backdrop-blur-sm border-b border-gray-800">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-20">
          {/* Logo */}
          <Link to="/" className="flex items-center space-x-3">
            <div className="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-lg flex items-center justify-center">
              <span className="text-white font-bold text-xl">{headerData.logoShort}</span>
            </div>
            <span className="text-xl font-bold text-white hidden xl:block">{headerData.logo}</span>
          </Link>
          
          {/* Desktop Navigation */}
          <nav className="hidden lg:flex items-center gap-12">
            {headerData.navigation.map((item) => {
              if (item.hasDropdown) {
                return (
                  <div
                    key={item.id}
                    ref={dropdownRef}
                    className="relative"
                    onMouseEnter={handleMouseEnter}
                    onMouseLeave={handleMouseLeave}
                  >
                    <button
                      className={`flex items-center space-x-1 font-medium transition-colors text-lg whitespace-nowrap ${
                        location.pathname.startsWith('/services')
                          ? 'text-emerald-400'
                          : 'text-gray-300 hover:text-emerald-400'
                      }`}
                    >
                      <span>{item.label}</span>
                      <ChevronDown className="h-4 w-4" />
                    </button>
                    
                    {isServicesOpen && (
                      <div 
                        className="absolute top-full left-0 mt-2 w-72 bg-gray-800 border border-gray-700 rounded-lg shadow-2xl py-2 z-50"
                        onMouseEnter={handleMouseEnter}
                        onMouseLeave={handleMouseLeave}
                      >
                        <Link
                          to="/services"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors font-semibold border-b border-gray-700"
                        >
                          All Services
                        </Link>
                        <Link
                          to="/services/logistics"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"
                        >
                          Logistics
                        </Link>
                        <Link
                          to="/services/automotive"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"
                        >
                          Automotive
                        </Link>
                        <Link
                          to="/services/commercial-trading"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"
                        >
                          Commercial Trading
                        </Link>
                        <Link
                          to="/services/management-services"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"
                        >
                          Management Services
                        </Link>
                        <Link
                          to="/services/information-media"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"
                        >
                          Information Media
                        </Link>
                        <Link
                          to="/services/information-technology"
                          onClick={() => setIsServicesOpen(false)}
                          className="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"
                        >
                          Information Technology
                        </Link>
                      </div>
                    )}
                  </div>
                );
              }
              
              return (
                <Link
                  key={item.id}
                  to={item.path}
                  className={`font-medium transition-colors text-lg whitespace-nowrap ${
                    isActive(item.path)
                      ? 'text-emerald-400'
                      : 'text-gray-300 hover:text-emerald-400'
                  }`}
                >
                  {item.label}
                </Link>
              );
            })}
          </nav>
          
          <Link to="/contact" className="hidden lg:block">
            <Button className="bg-emerald-600 hover:bg-emerald-700 text-white text-base px-6 py-2.5 whitespace-nowrap">
              Contact Us
            </Button>
          </Link>

          {/* Mobile Menu Button */}
          <button
            onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
            className="lg:hidden text-white"
          >
            {isMobileMenuOpen ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
          </button>
        </div>

        {/* Mobile Menu */}
        {isMobileMenuOpen && (
          <div className="lg:hidden py-4 border-t border-gray-800">
            <nav className="flex flex-col space-y-4">
              {headerData.navigation.map((item) => (
                <Link
                  key={item.id}
                  to={item.path}
                  onClick={() => setIsMobileMenuOpen(false)}
                  className={`font-medium transition-colors ${
                    isActive(item.path)
                      ? 'text-emerald-400'
                      : 'text-gray-300 hover:text-emerald-400'
                  }`}
                >
                  {item.label}
                </Link>
              ))}
            </nav>
          </div>
        )}
      </div>
    </header>
  );
};

export default Header;
